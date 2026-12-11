<?php
namespace PBO\MarketPlace;

require_once('./payment.php');

use PBO\MarketPlace\Payment;

class VirtualAccount extends Payment {

    public function pay() {
        return "Bayar via Va";
    }
}
