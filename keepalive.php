<?php

function newLine($i)
{
	if ($i % 100 == 0)
	{
		echo "\r\n (keepalive) -- ".number_format($i)." -- ".date('Y-m-d H:i:s')." ";
	}
	sleep(1);
	echo '.';
}

$i = 0;
newLine($i++);
while (true)
{
	newLine($i++);
}
