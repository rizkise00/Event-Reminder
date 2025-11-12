<?php

namespace App\Controllers;

use App\Models\Event;

class Dashboard extends BaseController
{
    protected $eventModel;

    public function __construct()
    {
        $this->eventModel = new Event();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $events = $this->eventModel->getByUser($userId);

        // Count events by stored status and update database if needed
        $totalUpcoming = 0;
        $totalOngoing = 0;
        $totalCompleted = 0;
        
        foreach ($events as &$event) {
            // Try to update status in database if it has changed
            $this->eventModel->updateStatusIfChanged(
                $event['id'],
                $event['event_date'],
                $event['event_end_date'] ?? null
            );
            
            // Refresh the event data to get the updated status from database
            $updatedEvent = $this->eventModel->findWithAllFields($event['id']);
            $event['status'] = $updatedEvent['status'];
            $event['countdown'] = $this->eventModel->getCountdown($event['event_date']);
            
            // Count events by stored status
            if ($event['status'] === 'Upcoming') {
                $totalUpcoming++;
            } elseif ($event['status'] === 'Ongoing') {
                $totalOngoing++;
            } elseif ($event['status'] === 'Completed') {
                $totalCompleted++;
            }
        }

        return view('dashboard/index', [
            'events' => $events,
            'totalUpcoming' => $totalUpcoming,
            'totalOngoing' => $totalOngoing,
            'totalCompleted' => $totalCompleted
        ]);
    }

    public function updateEventStatus()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $eventId = $this->request->getPost('event_id');
        $newStatus = $this->request->getPost('status');
        $userId = session()->get('user_id');

        // Verify event belongs to user
        $event = $this->eventModel->find($eventId);
        if (!$event || $event['user_id'] != $userId) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        // Update status
        $this->eventModel->update($eventId, ['status' => $newStatus]);
        
        // Get updated event with all fields
        $updatedEvent = $this->eventModel->findWithAllFields($eventId);
        $updatedEvent['status'] = $newStatus;

        return $this->response->setJSON(['success' => true, 'status' => $newStatus, 'event' => $updatedEvent]);
    }
}
