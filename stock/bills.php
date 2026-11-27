<?php

require("lib.php");

$bills=scandir("$DDATA/bills");

foreach($bills as $bill)
{
	if($bill!="."&&$bill!="..")
	{
		echo("<a href=\"bill.php?bill=$bill\" >$bill</a><br>");
	}
}

?>
