<?php
namespace PBO\MarketPlace;

require_once('./payment.php');

use PBO\MarketPlace\Payment;

class Qris extends Payment {

    public function pay() {
        return "Bayar via QRIS";
    }
}
