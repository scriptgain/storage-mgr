<?php

namespace Tests\Unit;

use App\Services\S3\SignatureV4;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/**
 * A signature that has run out has to be refused.
 *
 * Until 2026-09-29 this server verified the signature and never looked at the
 * clock. Because the signature covers X-Amz-Date and X-Amz-Expires, a client
 * could not tamper with them, so the values were always honest: they were just
 * never read. The consequences were real.
 *
 *   - Every presigned URL this store ever issued worked forever. One that
 *     leaked through browser history, a forwarded message or a Referer header
 *     was permanent access to a private object, whatever the bucket policy said.
 *   - A captured signed request could be replayed for as long as its key lived.
 *
 * Exercised through the private method by reflection on purpose: verify() needs
 * an AccessKey out of the database, and the rule being tested here is a
 * question about a clock, not about a key.
 */
class SignatureV4ExpiryTest extends TestCase
{
    protected function judge(Request $request, bool $isPresigned): ?string
    {
        $method = new ReflectionMethod(SignatureV4::class, 'expired');
        $method->setAccessible(true);

        return $method->invoke(new SignatureV4(), $request, $isPresigned);
    }

    protected function presigned(int $issuedOffset, int $expiresIn): Request
    {
        return Request::create('/bucket/object.jpg', 'GET', [
            'X-Amz-Date' => gmdate('Ymd\THis\Z', time() + $issuedOffset),
            'X-Amz-Expires' => (string) $expiresIn,
        ]);
    }

    protected function headerSigned(int $issuedOffset): Request
    {
        return Request::create('/bucket/object.jpg', 'GET', [], [], [], [
            'HTTP_X_AMZ_DATE' => gmdate('Ymd\THis\Z', time() + $issuedOffset),
        ]);
    }

    public function test_a_live_presigned_link_passes(): void
    {
        $this->assertNull($this->judge($this->presigned(0, 600), true));
    }

    public function test_a_presigned_link_past_its_expiry_is_refused(): void
    {
        // Signed an hour ago, good for one minute. Perfectly signed, long dead.
        $this->assertSame('ExpiredToken', $this->judge($this->presigned(-3600, 60), true));
    }

    public function test_a_presigned_link_expires_the_second_after_its_window(): void
    {
        $this->assertNull($this->judge($this->presigned(-59, 60), true));
        $this->assertSame('ExpiredToken', $this->judge($this->presigned(-61, 60), true));
    }

    public function test_a_link_signed_far_in_the_future_is_refused(): void
    {
        $this->assertSame('AccessDenied', $this->judge($this->presigned(7200, 600), true));
    }

    public function test_an_expiry_beyond_seven_days_is_refused(): void
    {
        // Without a ceiling the expiry check is decorative: a client just asks
        // for a link that lasts a year.
        $this->assertSame(
            'AuthorizationQueryParametersError',
            $this->judge($this->presigned(0, SignatureV4::MAX_EXPIRES_SECONDS + 1), true),
        );
    }

    public function test_a_presigned_link_with_no_expiry_is_refused(): void
    {
        $this->assertSame(
            'AuthorizationQueryParametersError',
            $this->judge(Request::create('/bucket/object.jpg', 'GET', [
                'X-Amz-Date' => gmdate('Ymd\THis\Z'),
            ]), true),
        );
    }

    public function test_a_signed_request_within_the_skew_window_passes(): void
    {
        $this->assertNull($this->judge($this->headerSigned(-60), false));
        $this->assertNull($this->judge($this->headerSigned(60), false));
    }

    public function test_a_signed_request_outside_the_skew_window_is_refused(): void
    {
        // Either a badly wrong clock or a replay. Both are refused, and the code
        // says which so an operator is not sent hunting a credential problem.
        $this->assertSame('RequestTimeTooSkewed', $this->judge($this->headerSigned(-3600), false));
        $this->assertSame('RequestTimeTooSkewed', $this->judge($this->headerSigned(3600), false));
    }

    public function test_a_request_with_no_date_at_all_is_refused(): void
    {
        $this->assertSame(
            'AuthorizationHeaderMalformed',
            $this->judge(Request::create('/bucket/object.jpg', 'GET'), false),
        );
    }
}
