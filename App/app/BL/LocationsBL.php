<?php
namespace LocationBL;
require __DIR__."/../DAL/Entities/LocationsDAL.php";
use AppDAL;
function getLocations(): array
{
    return  AppDAL\getLocations();
}