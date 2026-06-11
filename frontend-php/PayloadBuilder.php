<?php

class PayloadBuilder {

    public static function build(
        $ticketType,
        $basePrice,
        $quantity,
        $isMember
    ) {

        return json_encode([
            "ticketType" => $ticketType,
            "basePrice" => $basePrice,
            "quantity" => $quantity,
            "isMember" => $isMember
        ]);
    }
}