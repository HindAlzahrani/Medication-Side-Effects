<?php

function generateOTP(): string
{
    return str_pad(random_int(0, pow(10, 6) - 1), 6, '0', STR_PAD_LEFT);
}