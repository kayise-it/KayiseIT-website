<?php

namespace Tests\Unit;

use App\Models\Carousel;
use Tests\TestCase;

class CarouselLifetimeTest extends TestCase
{
    public function test_timed_slide_is_expired_after_its_end_date(): void
    {
        $slide = new Carousel();
        $slide->ends_at = now()->subDay()->endOfDay();

        $this->assertTrue($slide->isTimed());
        $this->assertTrue($slide->isExpired());
        $this->assertFalse($slide->reviewDue());
    }

    public function test_timed_slide_stays_visible_until_the_end_of_its_last_day(): void
    {
        $slide = new Carousel();
        $slide->ends_at = now()->endOfDay();

        $this->assertFalse($slide->isExpired());
    }

    public function test_evergreen_slide_is_due_when_the_review_date_has_passed(): void
    {
        $slide = new Carousel();
        $slide->created_at = now();
        $slide->review_at = now()->subDay();

        $this->assertFalse($slide->isExpired());
        $this->assertTrue($slide->reviewDue());
    }

    public function test_old_slide_without_dates_is_due_for_review(): void
    {
        $slide = new Carousel();
        $slide->created_at = now()->subDays(Carousel::REVIEW_AFTER_DAYS + 1);

        $this->assertTrue($slide->reviewDue());
        $this->assertStringContainsString('review due', $slide->lifetimeLabel());
    }

    public function test_slide_with_no_dates_at_all_is_due_for_review(): void
    {
        $slide = new Carousel();

        $this->assertTrue($slide->reviewDue());
    }

    public function test_custom_link_accepts_a_site_path_and_a_web_address(): void
    {
        $this->assertTrue(Carousel::isSafeCustomUrl('/gallery'));
        $this->assertTrue(Carousel::isSafeCustomUrl('https://www.kayiseit.com/gallery'));

        $this->assertFalse(Carousel::isSafeCustomUrl('javascript:alert(1)'));
        $this->assertFalse(Carousel::isSafeCustomUrl('//evil.example'));
        $this->assertFalse(Carousel::isSafeCustomUrl('/../.env'));
    }

    public function test_fresh_evergreen_slide_is_not_due(): void
    {
        $slide = new Carousel();
        $slide->created_at = now();
        $slide->review_at = now()->addDays(Carousel::REVIEW_AFTER_DAYS)->startOfDay();

        $this->assertFalse($slide->reviewDue());
        $this->assertFalse($slide->isExpired());
        $this->assertStringContainsString('Long-lasting', $slide->lifetimeLabel());
    }
}
