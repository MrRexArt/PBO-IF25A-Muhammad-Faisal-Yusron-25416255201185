<?php

namespace Pbo\Marketplace;

require_once('./payment.php');

use Pbo\Marketplace\payment;

class qris extends payment {
    public function pay() {
        return"bayar via Qris";
    }
}