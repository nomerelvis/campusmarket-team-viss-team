<?php
// Shared helper functions.

/**
 * Format a number as a Kenyan Shilling price, e.g. 28000 becomes "KES 28,000".
 */
function formatPrice($price)
{
    return 'KES ' . number_format((float) $price);
}
