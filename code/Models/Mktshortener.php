<?php

/**
 * ***************************************************************************
 * noolapi - API nool
 * Copyright 2021-2024 - https://synap.com.br
 * ***************************************************************************
 */

namespace Code\Models;

use CoffeeCode\DataLayer\DataLayer;

/**
 * ***************************************************************************
 * Modelo Mktshortener
 * ***************************************************************************
 */
class Mktshortener extends DataLayer {

    /**
     * Mktshortener constructor.
     */
    public function __construct() {
        parent::__construct("mktshorteners", []);
    }

}
