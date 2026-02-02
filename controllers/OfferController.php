<?php
require_once '../config/database.php';
require_once '../models/Offer.php';

class OfferController {
    private $offerModel;

    public function __construct() {
        global $db;
        $this->offerModel = new Offer($db);
    }

    public function getActiveCeramicOffers($limit) {
        return $this->offerModel->getActiveCeramicOffers($limit);
    }
}
?>