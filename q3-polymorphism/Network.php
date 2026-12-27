<?php
declare(strict_types=1);
/*
 * Name:       Bandua Issabella Selasi Dzifa
 * Student ID: 22438809
 * Question 3: Polymorphism (Checkout Payment Methods) - Network enum
 */

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}
