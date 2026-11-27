<?php

require("lib.php");


require("css.php");


function list_bill_items()
{
	global $ITEMS,$ISORT;
	global $BILL,$BILL_ISORT;
	global $bill_total;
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
	//echo("<h3>Lab: $sh_lab; Catgory: $sh_cat;</h3>");
	echo("<table>
	<tr>
		<th >SNO</th>
		<th>CODE</th>
		<th>Name + Tag</th>
		<th>Unit</th>
		<th>uPrice</th>
		<th>Price</th>
		<th>Total</th>
	</tr>
	\n");
		
	if(isset($BILL))
	{
			
		foreach($BILL as $key=>$val)
		{
			$item=$ITEMS[$key];
			$ibx=$BILL[$key];
			//if(( $lab=="all" || $item['lab']==$lab ) && ($cat=="all" || $item['cat']==$cat) )
			{
				$cnt++;
				
				$rem=$cnt%2;
				
				if($rem==1)
					$tr_cl="z_odd";
				else
					$tr_cl="z_even";
				
				
				$uprice=0;
				if($ibx['unit']>0)
				{
					$uprice=$ibx['price']/$ibx['unit'];
				}
				$BILL_CONF['total']+=$ibx['price'];
				if(!isset($BILL_CONF['grand_total']))
					$BILL_CONF['grand_total']=0;
				$BILL_CONF['grand_total']+=$ibx['price'];
				
				$tx="<tr class=\"$tr_cl\" >\n";
				$tx.="\t<td >".$cnt."</td>\n";
				$tx.="\t<td  >".$ibx['rcode']."</td>\n";
				$tx.="\t<td  >".$item['name'];
				if($ibx['tag']!="")
					$tx.=" [".$ibx['tag']."]";
				$tx.="</td>\n";
				$tx.="\t<td  >".$ibx['unit']."</td>\n";
				$tx.="\t<td  >".$uprice."</td>\n";
				$tx.="\t<td  >".$ibx['price']."</td>\n";
				$tx.="\t<td  >".$BILL_CONF['total']."</td>\n";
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
}

function make_bill($blx)
{
	global $DDATA, $GET_BILL,$BILL_CONF, $BILL;
	unset($GLOBALS['BILL']);
	//global $BILL;
	
	$BILL_CONF['total']=0;

	flx("$DDATA/bills/$blx",$GET_BILL);
	
	echo("<div class=\"z_pdiv\" >\n");
	echo("<h3>Title: ".$BILL_CONF['head']." <br>Date:".$BILL_CONF['date']."<br>".$BILL_CONF['info']."</h3>");

	list_bill_items();
	echo("</div>\n");
	$BILL_CONF['grand_total']+=$BILL_CONF['total'];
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

?>
