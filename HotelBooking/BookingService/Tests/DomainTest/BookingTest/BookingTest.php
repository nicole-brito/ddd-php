<?php

namespace DomainTest\BookingTest;

use Core\Domain\Entity\Booking;
use Core\Domain\Enums\Action;
use Core\Domain\Enums\Status;
use PHPUnit\Framework\TestCase;

class BookingTest extends TestCase
{
    protected function setUp(): void
    {
    }

    public function testShouldAlwaysStartWithCreatedStatus(): void
    {
        $booking = new Booking();

        $this->assertEquals(Status::Created, $booking->currentStatus);
    }

    public function testShouldSetStatusToPaidWhenPayingForABookingWithCreatedStatus(): void
    {
        $booking = new Booking();

        $booking->changeState(Action::Pay);

        $this->assertEquals(Status::Paid, $booking->currentStatus);
    }

    public function testShouldSetStatusToCanceldWhenCancelingABookingWithCreatedStatus(): void
    {
        $booking = new Booking();

        $booking->changeState(Action::Cancel);

        $this->assertEquals(Status::Canceled, $booking->currentStatus);
    }

    public function testShouldSetStatusToFinishedWhenFinishingAPaidBooking(): void
    {
        $booking = new Booking();

        $booking->changeState(Action::Pay);
        $booking->changeState(Action::Finish);

        $this->assertEquals(Status::Finished, $booking->currentStatus);
    }

    public function testShouldSetStatusToRefoundedWhenRefoundingAPaidBooking(): void
    {
        $booking = new Booking();

        $booking->changeState(Action::Pay);
        $booking->changeState(Action::Refound);

        $this->assertEquals(Status::Refounded, $booking->currentStatus);
    }

    public function testShouldSetStatusToCreatedWhenReopeningACanceledBooking(): void
    {
        $booking = new Booking();

        $booking->changeState(Action::Cancel);
        $booking->changeState(Action::Reopen);

        $this->assertEquals(Status::Created, $booking->currentStatus);
    }

    public function testShouldNotChangeStatusWhenRefoundingABookingWithCreatedStatus(): void
    {
        $booking = new Booking();

        $booking->changeState(Action::Refound);

        $this->assertEquals(Status::Created, $booking->currentStatus);
    }

    public function testShouldNotChangeStatusWhenRefoundingAFinishedBooking(): void
    {
        $booking = new Booking();

        $booking->changeState(Action::Pay);
        $booking->changeState(Action::Finish);
        $booking->changeState(Action::Refound);

        $this->assertEquals(Status::Finished, $booking->currentStatus);
    }
}