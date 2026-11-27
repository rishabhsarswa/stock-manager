<?php

function flx($file,$fn)
{
	global $FLX;
	$FLX['file']=$file;
	$lno=0;
	$handle = fopen($file, "r");

	if ($handle) {
	    while (($line = fgets($handle)) !== false) {
	    	$lno++;
	    	$FLX['lno']=$lno;
		// Process the line (use trim() to remove trailing newline characters)
		//echo trim($line) . PHP_EOL;
		$line=str_replace("\n","",$line);
		if($line!="")
			$fn($line);
	    }

	    fclose($handle);
	}
}

$ghan=function($x)
{
	echo("$x\n");
};
function sink($x)
{
	$x=str_replace("\n","",$x);
	$x=str_replace("\t","",$x);
	$x=str_replace(" ","",$x);
	return $x;
}
function argify($x)
{
	$len=strlen($x);
	
	$in_qoute=false;
	
	$cnt=0;
	
	for($i=0;$i<$len;$i++)
	{
		$c=$x[$i];
		if($c=="\"")
		{
			if($in_qoute)
				$in_qoute=false;
			else
				$in_qoute=true;
		}
		else
		{
			if($in_qoute==false)
			{
				if($c==" " || $c=="\t")
				{
					if(isset($rec[$cnt]) && $rec[$cnt]!="")
						$cnt++;
				
				}
				else
				{
					if(!isset($rec[$cnt]))
						$rec[$cnt]="";
					$rec[$cnt].=$c;
				
				}
			}
			else
			{
				if(!isset($rec[$cnt]))
					$rec[$cnt]="";
				$rec[$cnt].=$c;
			}
		}
		//echo($x[$i]."\n");
	}
	//print_r($rec);
	return $rec;

}
$GET_ITEMS=function($x)
{
	global $ITEMS,$ISORT;
	global $FLX;
	//if(!isset($ITEMS['total']))
	//	$ITEMS['total']=0;
	//$x=strtolower($x);
	if(isset($x[0]) && $x[0]=="#")
		return;
	
	$args=argify($x);
	
	foreach($args as $arg)
	{
		//$arg=sink($arg);
		if($arg!="")
		{
			$pts=explode("=",$arg);
			if(isset($pts[1]))
			{
				$rec[strtolower($pts[0])]=$pts[1];
			}
		}
	}
	if(isset($rec['code']) && $rec['code']!="")
	{
		$rec['rcode']=$rec['code'];
		$rec['code']=strtolower($rec['code']);
		if(!isset($rec['lab']))
			$rec['lab']="null";
		$rec['lab']=strtolower($rec['lab']);
		if(!isset($rec['name']))
			$rec['name']="unknown";
		if(!isset($rec['cat']))
			$rec['cat']="fix";
		
		$rec['file']=$FLX['file'];
		$rec['dir']=$FLX['dir'];
		$rec['lno']=$FLX['lno'];
		
		$rec['stock']=0;
		
		
		if(isset($ITEMS[$rec['code']]))
		{
			$grec=$ITEMS[$rec['code']];
			echo("------ error in items list at code=".$rec['code']."  -----\n");
			echo("checkin \"".$grec['file']."\"@".$grec['lno']."\":\"".$grec['name']."\" \nalready \"".$rec['file']."\"@".$rec['lno']."\":\"".$rec['name']."\"\n");
			exit(1);
		}
		
		$ISORT[$rec['code']]=strtolower($rec['name']);
		$ITEMS[$rec['code']]=$rec;
	}
	


};
//flx("data/bills/demo.txt",$ghan);
function fld($dir,$func)
{
	//global $GET_ITEMS;
	global $FLX;
	$FLX['dir']=$dir;
	$files=scandir($dir);
	foreach($files as $file)
	{
		if($file!="." && $file!="..")
			flx("$dir/$file",$func);
	}
}

$DDATA="data";

fld("$DDATA/items",$GET_ITEMS);

asort($ISORT, SORT_STRING | SORT_FLAG_CASE);

//print_r($ITEMS);


$GET_BILL=function($x)
{
	global $BILL,$BILL_ISORT,$BILL_CONF;
	global $FLX;
	global $ITEMS,$ISORT;
	//if(!isset($ITEMS['total']))
	//	$ITEMS['total']=0;
	//$x=strtolower($x);
	if(isset($x[0]) && $x[0]=="#")
		return;
	
	$args=argify($x);
	
	foreach($args as $arg)
	{
		//$arg=sink($arg);
		if($arg!="")
		{
			$pts=explode("=",$arg);
			if(isset($pts[1]))
			{
				$rec[strtolower($pts[0])]=$pts[1];
			}
		}
	}
	if(isset($rec['head']) && $rec['head']!="")
	{
		$BILL_CONF['head']=$rec['head'];
		$BILL_CONF['date']="0000/00/00";
		$BILL_CONF['info']="";
		if(isset($rec['date']) && $rec['date']!="")
			$BILL_CONF['date']=$rec['date'];
		if(isset($rec['info']) && $rec['info']!="")
			$BILL_CONF['info']=$rec['info'];
	}
	else if(isset($rec['code']) && $rec['code']!="")
	{
		$rec['rcode']=$rec['code'];
		$rec['code']=strtolower($rec['code']);
		if(!isset($rec['lab']))
			$rec['lab']="null";
		$rec['lab']=strtolower($rec['lab']);
		if(!isset($rec['name']))
			$rec['name']="unknown";
		if(!isset($rec['cat']))
			$rec['cat']="fix";
		
		if(!isset($rec['unit']))
			$rec['unit']=0;
		
		if(!isset($rec['price']))
			$rec['price']=0;
			
		if(!isset($rec['tag']))
			$rec['tag']="";
		
		$rec['file']=$FLX['file'];
		$rec['dir']=$FLX['dir'];
		$rec['lno']=$FLX['lno'];
		
		if(!isset($ITEMS[$rec['code']]))
		{
			echo("------ error item not found code=".$rec['code']."  -----\n");
			echo("checkin ".$rec['file']."\"@".$rec['lno']."\":\"".$rec['name']."\"\n");
			exit(1);
		}
		else
		{
			$ITEMS[$rec['code']]['stock']+=$rec['unit'];
		}
		
		$BILL_ISORT[$rec['code']]=strtolower($rec['name']);
		$BILL[$rec['code']]=$rec;
	}
	


};



