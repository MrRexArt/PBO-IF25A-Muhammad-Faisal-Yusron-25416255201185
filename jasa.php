<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstant.php');
require_once('./payment.php');

use Pbo\Marketplace\produk;
use Pbo\Marketplace\payment;

class Jasa {

    use produk;

    public function payment(payment $payment) {
        
        return $payment->pay();

    }
}