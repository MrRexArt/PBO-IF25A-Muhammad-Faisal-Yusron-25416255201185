<?php

namespace Pbo\Marketplace;

interface paymentinterface {
    public function pay ();
}

class payment implements paymentinterface {
    public function pay() {
        return "metode pembayaran";
    }
}