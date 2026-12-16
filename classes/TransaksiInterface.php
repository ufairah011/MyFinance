<?php

interface TransaksiInterface
{
    public function getJenis();

    public function getJumlah();

    public function getKeterangan();

    public function hitungTotal();
}
