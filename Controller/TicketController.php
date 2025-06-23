<?php

namespace Blog\Controller;

use Blog\Model\EventModel;
use Blog\Model\TicketModel;

class TicketController {

    protected $view;
    protected $ticketModel;
    protected $eventModel;

    public function __construct($view) {
        $this->ticketModel = new TicketModel();
        $this->eventModel = new EventModel();
        $this->view = $view;
    }
    
    public function buyTicket() {
        $userId = $_POST['userId'];
        $eventId = $_POST['eventId'];
        $gueltigkeitsdatum = $_POST['gueltigkeitsdatum'];

        $values = array("userId" => $userId,
            "eventId" => $eventId,
            "gueltigkeitsdatum" => $gueltigkeitsdatum);

        $this->ticketModel->buyTicket($values);
        $event = $this->eventModel->getEvent($eventId);
        $this->view->setVars([
                "event" => $event[0]
            ]
        );
    }

    public function hasTicket() {
        $userId = $_GET["userId"];
        $eventId = $_GET["eventId"];
        $erg = $this->ticketModel->hasTicket($userId, $eventId);
        echo json_encode($erg, JSON_UNESCAPED_UNICODE);
    }

}