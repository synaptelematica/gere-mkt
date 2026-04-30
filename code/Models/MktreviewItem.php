<?php

/**
 * ***************************************************************************
 * noolapi - API nool
 * Copyright 2021-2025 - https://synap.com.br
 * ***************************************************************************
 */

namespace Code\Models;

use CoffeeCode\DataLayer\DataLayer;

/**
 * ***************************************************************************
 * Modelo MktreviewItem
 * ***************************************************************************
 */
class MktreviewItem extends DataLayer {

    /**
     * MktreviewItem constructor.
     */
    public function __construct() {
        parent::__construct("mktreviewsitems", []);
    }

}
