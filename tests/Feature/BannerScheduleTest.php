<?php

namespace Tests\Feature;

use App\Models\admin\Banner;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/** Admin → Banner → "Schedule banner": shown on the site only between Show from / Show until (India time). */
class BannerScheduleTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;
    private Banner $banner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::where('user_type', 'Admin')->first() ?? $this->markTestSkipped('No admin user in database.');
        $this->banner = Banner::where('status', 'active')->first() ?? $this->markTestSkipped('No active banner.');
    }

    /** Save through the real admin form (no new image, so the banner's file is untouched). */
    private function save(array $schedule)
    {
        return $this->actingAs($this->admin)->post('/admin/banner/add_banner', array_merge([
            'banner_id' => $this->banner->id,
            'title' => $this->banner->title,
            'url' => $this->banner->url,
            'status' => 'active',
        ], $schedule));
    }

    private function onSite(): bool
    {
        $ids = array_column($this->postJson('/api/web/banner_list')->assertOk()->json('data'), 'id');
        return in_array($this->banner->id, $ids);
    }

    private function ist(Carbon $utc): string
    {
        return $utc->copy()->setTimezone('Asia/Kolkata')->format('Y-m-d\TH:i');
    }

    public function test_banner_shows_only_inside_its_schedule()
    {
        $now = now('UTC');

        $this->save(['schedule_enabled' => 1, 'schedule_starts_at' => $this->ist($now->copy()->addDay()), 'schedule_ends_at' => $this->ist($now->copy()->addDays(3))])
            ->assertRedirect('admin/banner/list');
        $this->assertFalse($this->onSite(), 'upcoming: hidden');
        $this->assertSame('upcoming', $this->banner->fresh()->scheduleState());

        $this->save(['schedule_enabled' => 1, 'schedule_starts_at' => $this->ist($now->copy()->subHour()), 'schedule_ends_at' => $this->ist($now->copy()->addHour())]);
        $this->assertTrue($this->onSite(), 'live: shown');
        $this->assertSame('live', $this->banner->fresh()->scheduleState());

        $this->save(['schedule_enabled' => 1, 'schedule_starts_at' => $this->ist($now->copy()->subDays(3)), 'schedule_ends_at' => $this->ist($now->copy()->subDay())]);
        $this->assertFalse($this->onSite(), 'ended: hidden');

        $this->save(['schedule_enabled' => 1, 'schedule_starts_at' => '', 'schedule_ends_at' => $this->ist($now->copy()->addDay())]);
        $this->assertTrue($this->onSite(), 'no start date: shown until the end date');

        $this->save([]); // switch off
        $this->assertTrue($this->onSite(), 'scheduling off: shown while Active');
        $this->assertNull($this->banner->fresh()->schedule_starts_at);
    }

    public function test_times_are_india_time()
    {
        $this->save(['schedule_enabled' => 1, 'schedule_starts_at' => '2027-01-05T10:00', 'schedule_ends_at' => '2027-01-10T18:30']);
        $b = $this->banner->fresh();
        $this->assertSame('2027-01-05 04:30:00', Carbon::parse($b->schedule_starts_at)->format('Y-m-d H:i:s'), 'stored as UTC');
        $this->assertSame('2027-01-05T10:00', $b->scheduleLocal('schedule_starts_at'), 'shown back in IST');

        $this->actingAs($this->admin)->get('/admin/banner/list')->assertOk()
            ->assertSee('Upcoming')->assertSee('05 Jan 2027, 10:00 AM');
        $this->actingAs($this->admin)->get('/admin/banner/edit_banner?form_id=' . $b->id)->assertOk()
            ->assertSee('name="schedule_enabled"', false)->assertSee('value="2027-01-05T10:00"', false);
    }

    public function test_bad_schedules_are_refused()
    {
        $this->save(['schedule_enabled' => 1])->assertSessionHasErrors('schedule_starts_at');
        $this->save(['schedule_enabled' => 1, 'schedule_starts_at' => '2027-01-10T10:00', 'schedule_ends_at' => '2027-01-05T10:00'])
            ->assertSessionHasErrors('schedule_ends_at');
        $this->assertFalse((bool) $this->banner->fresh()->schedule_enabled, 'nothing saved');
    }
}
