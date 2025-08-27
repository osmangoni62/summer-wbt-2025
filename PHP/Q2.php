<?php
$amount = 22000;
$vat = $amount * 0.15;

echo "Amount = $amount <br>";
echo "VAT (15%) = $vat <br>";
echo "total VAT = " . ($amount + $vat);
?>
