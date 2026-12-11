<?php

namespace PBO\MarketPlace;

require_once('./PropertyConstants.php');

use PBO\MarketPlace\Produk;

class Jasa{
    
    use Produk;
    
    public function payment(Payment $payment) {
        return $payment->pay();
    }

}