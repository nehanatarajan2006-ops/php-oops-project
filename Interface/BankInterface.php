<?php
 
interface BankInterface
{
    public function deposit($amount);
 
    public function withdraw($amount);
}