<?php

class Bookings extends Controller
{
    private function redirect(string $path = ""): void
    {
        header("Location: " . ROOT . "/bookings" . $path);
        exit;
    }

    private function input(): array
    {
        $fields = [
            "guest_name",
            "guest_email",
            "room_number",
            "room_type",
            "check_in",
            "check_out",
            "status",
            "nightly_rate",
        ];

        $data = array_map("trim", array_intersect_key($_POST, array_flip($fields)));

        if (($data["guest_email"] ?? "") === "") {
            $data["guest_email"] = null;
        }

        return $data;
    }

    public function index(): void
    {
        $bookingModel = new Booking();
        $this->view("bookings/index", [
            "bookings" => $bookingModel->all(),
            "title" => "Room Reservations",
        ]);
    }

    public function create(): void
    {
        $bookingModel = new Booking();
        $errors = [];
        $old = [
            "status" => "Reserved",
            "room_type" => "Standard",
        ];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $old = $this->input();
            $errors = $bookingModel->validate($old);

            if (empty($errors)) {
                $bookingModel->insert($old);
                $this->redirect();
            }
        }

        $this->view("bookings/create", [
            "title" => "New Room Reservation",
            "errors" => $errors,
            "booking" => $old,
        ]);
    }

    public function update($id = null): void
    {
        $bookingModel = new Booking();
        $row = $bookingModel->find($id);

        if (!$row) {
            $this->redirect();
        }

        $errors = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $row = array_merge($row, $this->input());
            $errors = $bookingModel->validate($row);

            if (empty($errors)) {
                $bookingModel->update($id, $row);
                $this->redirect();
            }
        }

        $this->view("bookings/update", [
            "title" => "Edit Reservation",
            "errors" => $errors,
            "booking" => $row,
        ]);
    }

    public function delete($id = null): void
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && $id !== null) {
            (new Booking())->delete($id);
        }
        $this->redirect();
    }
}