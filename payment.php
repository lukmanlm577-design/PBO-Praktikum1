<?php

namespace PBO\MarketPlace;
interface PaymentInterface {

    public function pay();
}
class payment implements PaymentInterface {

    public function pay() {
        return "metode pembayaran berhasil dilakukan";
    }
}