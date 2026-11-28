<?php

require("lib.php");

require("css.php");

function list_lab_items($lab,$cat,$sort)
{
	global $ITEMS,$ISORT;
	$cnt=0;
	
	$sh_lab="NULL";
	switch ($lab) {
	    case "all":
		$sh_lab= "ALL";
		break;
	    case "phy":
		$sh_lab= "Physics";
		break;
	    case "bio":
		$sh_lab= "Biology";
		break;
	    case "che":
		$sh_lab= "Chemistry";
		break;
	    default:
		$sh_lab="Unknown";
	}
	$sh_cat="NULL";
	switch ($cat) {
	    case "all":
		$sh_cat= "ALL";
		break;
	    case "fix":
		$sh_cat= "Permanent";
		break;
	    case "tmp":
		$sh_cat= "Consumable";
		break;
	    default:
		$sh_cat="Unknown";
	}
	echo("<div class=\"z_pdiv\" >\n");
	echo("<h3>Lab: $sh_lab; Catgory: $sh_cat;</h3>");
	echo("<table>
	<tr>
		<th >SNO</th>
		<th>LAB</th>
		<th>CAT</th>
		<th  >CODE</th>
		<th  >Name</th>
		<th  >Stock</th>
		
	</tr>
	\n");
		//print_r($ITEMS);
		if($sort=="alpha")
			$arsr=$ISORT;
		else
			$arsr=$ITEMS;
	
	if(isset($ITEMS))
	{
			
		foreach($arsr as $key=>$val)
		{
			$item=$ITEMS[$key];
			if(( $lab=="all" || $item['lab']==$lab ) && ($cat=="all" || $item['cat']==$cat) )
			{
				$cnt++;
				
				$rem=$cnt%2;
				
				if($rem==1)
					$tr_cl="z_odd";
				else
					$tr_cl="z_even";
				
				$tx="<tr class=\"$tr_cl\" >\n";
				$tx.="\t<td >".$cnt."</td>\n";
				$tx.="\t<td>".$item['lab']."</td>\n";
				$tx.="\t<td>".$item['cat']."</td>\n";
				$tx.="\t<td  >".$item['rcode']."</td>\n";
				$tx.="\t<td  >".$item['name']."</td>\n";
				$tx.="\t<td  >".$item['stock']."</td>\n";
				$tx.="</tr>\n";
				/*
				$tx.="<tr class=\"$tr_cl\" >\n";
				$tx.="\t<td></td>\n";
				$tx.="\t<td>".$item['lab']."</td>\n";
				$tx.="\t<td>".$item['cat']."</td>\n";
				$tx.="</tr>\n";
				*/
				echo($tx);
			}
		}
		
	}
	echo("</table><br>\n");
	echo("</div>\n");
}


function make_bill($blx)
{
	global $DDATA, $GET_BILL,$BILL_CONF, $BILL;
	unset($GLOBALS['BILL']);
	//global $BILL;
	
	$BILL_CONF['total']=0;

	flx("$DDATA/bills/$blx",$GET_BILL);
	
}
function make()
{
	global $DDATA, $BILL_CONF;
	if(isset($_GET['bill']) && $_GET['bill']!="")
	{
		make_bill($_GET['bill']);
	}
	else
	{
		
		$bills=scandir("$DDATA/bills");

		foreach($bills as $bill)
		{
			if($bill!="."&&$bill!="..")
			{
				make_bill($bill);
				//print_r($BILL_CONF);
			}
		}
		
		//print_r($BILL);
	}
}
make();

//list_lab_items("phy","fix","alpha");

list_lab_items("phy","all","alpha");
list_lab_items("bio","all","alpha");
list_lab_items("che","all","alpha");


list_lab_items("bio","fix","alpha");
list_lab_items("phy","fix","alpha");


list_lab_items("che","tmp","alpha");
list_lab_items("phy","tmp","alpha");
list_lab_items("bio","tmp","alpha");

//list_lab_items("bio","all","alpha");
//list_lab_items("phy","all","alpha");

?>
