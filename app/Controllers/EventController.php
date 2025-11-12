<?php

namespace App\Controllers;

use App\Models\Event;

class EventController extends BaseController
{
    protected $eventModel;

    public function __construct()
    {
        $this->eventModel = new Event();
    }

    public function create()
    {
        return view('event/create');
    }

    public function store()
    {
        $userId = session()->get('user_id');
        $title = $this->request->getPost('title');
        $description = $this->request->getPost('description');
        $eventDate = $this->request->getPost('event_date');
        $eventEndDate = $this->request->getPost('event_end_date');
        $location = $this->request->getPost('location');

        $this->eventModel->insert([
            'user_id' => $userId,
            'title' => $title,
            'description' => $description,
            'event_date' => $eventDate,
            'event_end_date' => $eventEndDate,
            'location' => $location,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/dashboard')->with('success', 'Event created successfully');
    }

    public function edit($id)
    {
        $event = $this->eventModel->find($id);

        if (!$event) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Event not found');
        }

        return view('event/edit', ['event' => $event]);
    }

    public function update($id)
    {
        $title = $this->request->getPost('title');
        $description = $this->request->getPost('description');
        $eventDate = $this->request->getPost('event_date');
        $eventEndDate = $this->request->getPost('event_end_date');
        $location = $this->request->getPost('location');

        $this->eventModel->update($id, [
            'title' => $title,
            'description' => $description,
            'event_date' => $eventDate,
            'event_end_date' => $eventEndDate,
            'location' => $location,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/dashboard')->with('success', 'Event updated successfully');
    }

    public function delete($id)
    {
        $this->eventModel->delete($id);
        return redirect()->to('/dashboard')->with('success', 'Event deleted successfully');
    }
}
