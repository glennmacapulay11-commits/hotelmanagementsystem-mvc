<?php

class Booking extends Model
{
    protected string $table = "bookings";
    protected array $allowedColumns = [
        "guest_name",
        "guest_email",
        "room_number",
        "room_type",
        "check_in",
        "check_out",
        "status",
        "nightly_rate",
    ];

    public function validate(array $data): array
    {
        $errors = [];

        if (trim($data["guest_name"] ?? "") === "") {
            $errors[] = "Guest name is required.";
        }

        $email = trim($data["guest_email"] ?? "");
        if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Guest email must be a valid email address.";
        }

        if (trim($data["room_number"] ?? "") === "") {
            $errors[] = "Room number is required.";
        }

        $validTypes = ["Standard", "Deluxe", "Suite", "Family"];
        if (!in_array($data["room_type"] ?? "", $validTypes, true)) {
            $errors[] = "Room type must be Standard, Deluxe, Suite, or Family.";
        }

        $checkInRaw = $data["check_in"] ?? "";
        $checkOutRaw = $data["check_out"] ?? "";

        $dIn = DateTime::createFromFormat("Y-m-d", $checkInRaw);
        if (!$dIn || $dIn->format("Y-m-d") !== $checkInRaw) {
            $errors[] = "Check-in date must be a valid date.";
        }

        $dOut = DateTime::createFromFormat("Y-m-d", $checkOutRaw);
        if (!$dOut || $dOut->format("Y-m-d") !== $checkOutRaw) {
            $errors[] = "Check-out date must be a valid date.";
        }

        if ($dIn && $dOut && $dIn->format("Y-m-d") === $checkInRaw && $dOut->format("Y-m-d") === $checkOutRaw) {
            if ($dOut <= $dIn) {
                $errors[] = "Check-out date must be after the check-in date.";
            }
        }

        $validStatuses = ["Reserved", "Checked-In", "Checked-Out", "Cancelled"];
        if (!in_array($data["status"] ?? "", $validStatuses, true)) {
            $errors[] = "Booking status is invalid.";
        }

        $rate = $data["nightly_rate"] ?? "";
        if (!is_numeric($rate) || (float)$rate <= 0) {
            $errors[] = "Nightly rate must be a positive number.";
        }

        return $errors;
    }
}