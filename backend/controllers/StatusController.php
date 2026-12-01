<?php

namespace Backend\Controllers;

use Backend\Models\StatusModel;
use Backend\Models\UserModel;
use Exception;

class StatusController
{
    private StatusModel $statusModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->statusModel = new StatusModel();
        $this->userModel = new UserModel();
    }

    public function approveAction(int $bookingId, string $paymentDetails): bool
    {
        $booking = $this->statusModel->getBookingById($bookingId);
        if (!$booking) {
            return false;
        }
        return $this->statusModel->approveBooking($bookingId, $paymentDetails);
    }

    public function declineAction(int $bookingId, string $rejectionReason = ''): bool
    {
        $booking = $this->statusModel->getBookingById($bookingId);
        if (!$booking) {
            return false;
        }
        return $this->statusModel->declineBooking($bookingId, $rejectionReason);
    }

    public function activeAction(int $bookingId): bool
    {
        $booking = $this->statusModel->getBookingById($bookingId);
        if (!$booking) {
            return false;
        }
        return $this->statusModel->activeBooking($bookingId, (int)$booking['car_id']);
    }

    public function deleteAction(int $bookingId, string $rejectionReason = ''): bool
    {
        $booking = $this->statusModel->getBookingById($bookingId);
        if (!$booking) {
            return false;
        }
        return $this->statusModel->deleteBooking($bookingId, (int)$booking['car_id'], $rejectionReason);
    }

    public function completeAction(int $bookingId): bool
    {
        $booking = $this->statusModel->getBookingById($bookingId);
        if (!$booking) {
            return false;
        }
        return $this->statusModel->completeBooking($bookingId, (int)$booking['car_id']);
    }
    public function approveUserVerification(int $userId, string $status = 'approved'): bool
    {
        // Pass null as the 3rd parameter to clear any existing rejection reasons on approval
        return $this->userModel->updateUserVerificationStatus($userId, $status, null);
    }

    public function rejectUserVerification(int $userId, string $status = 'rejected', ?string $rejectionReason = null): bool
    {
        return $this->userModel->updateUserVerificationStatus($userId, $status, $rejectionReason);
    }
}