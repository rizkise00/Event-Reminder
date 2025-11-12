<?php

namespace App\Models;

use CodeIgniter\Model;

class Event extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['user_id', 'title', 'description', 'event_date', 'event_end_date', 'location', 'status', 'created_at', 'updated_at'];
    protected $useTimestamps = false;

    public function getByUser($userId)
    {
        return $this->select('id, user_id, title, description, event_date, event_end_date, location, status, created_at, updated_at')
                    ->where('user_id', $userId)
                    ->orderBy('event_date', 'ASC')
                    ->findAll();
    }

    public function findWithAllFields($id)
    {
        return $this->select('id, user_id, title, description, event_date, event_end_date, location, status, created_at, updated_at')
                    ->find($id);
    }

    public function getStatus($eventDate, $eventEndDate = null)
    {
        $now = new \DateTime('now', new \DateTimeZone('Asia/Jakarta'));
        $eventStart = new \DateTime($eventDate, new \DateTimeZone('Asia/Jakarta'));
        $eventEnd = $eventEndDate ? new \DateTime($eventEndDate, new \DateTimeZone('Asia/Jakarta')) : null;

        // If start date hasn't arrived yet
        if ($eventStart > $now) {
            return 'Upcoming';
        }

        // If there's an end date
        if ($eventEnd) {
            // If end date has passed
            if ($eventEnd < $now) {
                return 'Completed';
            }
            // If we're between start and end dates
            if ($eventStart <= $now && $now <= $eventEnd) {
                return 'Ongoing';
            }
        } else {
            // No end date, so if start date has passed, it's completed
            if ($eventStart < $now) {
                return 'Completed';
            }
            // If today is the start date, it's ongoing
            if ($eventStart->format('Y-m-d') === $now->format('Y-m-d')) {
                return 'Ongoing';
            }
        }

        return 'Upcoming';
    }

    public function updateStatusIfChanged($eventId, $eventDate, $eventEndDate = null)
    {
        $newStatus = $this->getStatus($eventDate, $eventEndDate);
        
        // Get current status from database
        $result = $this->select('status')->find($eventId);
        $currentStatus = $result['status'] ?? 'Upcoming';
        
        // Update if status has changed
        if ($currentStatus !== $newStatus) {
            $this->update($eventId, ['status' => $newStatus]);
            return true;
        }
        
        return false;
    }

    public function getCountdown($eventDate)
    {
        $now = new \DateTime('now', new \DateTimeZone('Asia/Jakarta'));
        $eventTime = new \DateTime($eventDate, new \DateTimeZone('Asia/Jakarta'));

        if ($eventTime <= $now) {
            return null;
        }

        $interval = $now->diff($eventTime);
        $days = $interval->days;
        $hours = $interval->h;
        $minutes = $interval->i;
        $seconds = $interval->s;

        return [
            'days' => $days,
            'hours' => $hours,
            'minutes' => $minutes,
            'seconds' => $seconds,
            'formatted' => $this->formatCountdown($days, $hours, $minutes, $seconds)
        ];
    }

    public function formatCountdown($days, $hours, $minutes, $seconds)
    {
        $parts = [];
        
        if ($days > 0) {
            $parts[] = "{$days}d";
        }
        if ($hours > 0 || $days > 0) {
            $parts[] = "{$hours}h";
        }
        if ($minutes > 0 || $hours > 0 || $days > 0) {
            $parts[] = "{$minutes}m";
        }
        $parts[] = "{$seconds}s";
        
        return implode(' ', $parts);
    }
}
