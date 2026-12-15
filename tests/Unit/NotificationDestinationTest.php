<?php

namespace Tests\Unit;

use App\Models\Notification;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Models\User;
use App\Support\NotificationDestination;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase;

final class NotificationDestinationTest extends TestCase
{
    public function createApplication(): Application
    {
        $application = require dirname(__DIR__, 2).'/bootstrap/app.php';
        $application->make(Kernel::class)->bootstrap();

        return $application;
    }

    public function test_existing_absolute_local_urls_are_replaced_by_current_internal_request_routes(): void
    {
        $request = new SpaceRequest(['id' => 43, 'type' => 'Facility', 'requester_id' => 7]);
        $request->id = 43;
        $notification = new Notification([
            'type' => 'request_approved',
            'data' => ['action' => 'request', 'url' => 'http://127.0.0.1:8000/requests/43'],
        ]);
        $notification->setRelation('request', $request);
        $user = $this->authorizedUserFor($request);

        $this->assertSame('/requests/43', NotificationDestination::for($notification, $user));
    }

    public function test_notification_action_maps_to_its_named_internal_destination(): void
    {
        $request = new SpaceRequest(['id' => 43, 'type' => 'Facility', 'requester_id' => 7]);
        $request->id = 43;
        $user = $this->authorizedUserFor($request);

        foreach ([
            'approval' => '/approvals/43',
            'appeal' => '/appeals/43',
            'request' => '/requests/43',
        ] as $action => $expected) {
            $notification = new Notification(['type' => 'request_update', 'data' => [
                'action' => $action,
                'url' => 'https://untrusted.example/old-destination',
            ]]);
            $notification->setRelation('request', $request);

            $this->assertSame($expected, NotificationDestination::for($notification, $user));
        }
    }

    public function test_review_reminders_keep_their_approval_queue_destination(): void
    {
        $request = new SpaceRequest(['type' => 'Facility', 'requester_id' => 7]);
        $request->id = 43;
        $notification = new Notification(['type' => 'reviewer_reminder', 'data' => [
            'url' => 'http://127.0.0.1:8000/approvals',
        ]]);
        $notification->setRelation('request', $request);

        $this->assertSame('/approvals', NotificationDestination::for($notification, $this->authorizedUserFor($request)));
    }

    public function test_new_notification_routes_are_stored_as_relative_urls(): void
    {
        $this->assertSame('/requests/43', NotificationDestination::relativeRoute('requests.show', ['request' => 43]));
        $this->assertSame('/approvals/43', NotificationDestination::relativeRoute('approvals.show', ['request' => 43]));
        $this->assertSame('/appeals/43', NotificationDestination::relativeRoute('appeals.show', ['request' => 43]));
    }

    public function test_resource_notifications_use_only_authorized_internal_resource_routes(): void
    {
        $request = new SpaceRequest(['id' => 43, 'type' => 'Equipment', 'requester_id' => 7]);
        $request->id = 43;
        $resource = new Resource(['id' => 9, 'kind' => 'Equipment']);
        $resource->id = 9;
        $notification = new Notification(['type' => 'equipment_update', 'data' => [
            'action' => 'resource', 'resource_id' => 9,
            'url' => 'http://127.0.0.1:8000/resources/9',
        ]]);
        $notification->setRelation('request', $request);
        $user = \Mockery::mock(User::class)->makePartial();
        $user->shouldReceive('can')->once()->with('view', $resource)->andReturn(true);

        $this->assertSame('/resources/9', NotificationDestination::for($notification, $user, $resource));
    }

    public function test_unauthorized_notification_destinations_are_not_rendered(): void
    {
        $request = new SpaceRequest(['id' => 43, 'type' => 'Facility', 'requester_id' => 7]);
        $request->id = 43;
        $notification = new Notification(['type' => 'request_update', 'data' => [
            'action' => 'request', 'url' => 'http://127.0.0.1:8000/requests/43',
        ]]);
        $notification->setRelation('request', $request);
        $user = \Mockery::mock(User::class)->makePartial();
        $user->shouldReceive('can')->once()->with('view', $request)->andReturn(false);

        $this->assertNull(NotificationDestination::for($notification, $user));
    }

    private function authorizedUserFor(SpaceRequest $request): User
    {
        $user = \Mockery::mock(User::class)->makePartial();
        $user->shouldReceive('can')->with('view', $request)->andReturn(true);

        return $user;
    }
}
