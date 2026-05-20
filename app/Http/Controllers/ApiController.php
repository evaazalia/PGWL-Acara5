<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PointsModel;
use App\Models\PolylinesModel;
use App\Models\PolygonsModel;

class ApiController extends Controller
{
    public function __construct()
    {
        $this->points = new PointsModel();
        $this->polygons = new PolygonsModel();
        $this->polylines = new PolylinesModel();
    }

    public function geojson_points()
    {
        $points = $this->points->geojson_points();

        return response()->json($points, 200, [], JSON_NUMERIC_CHECK);
    }

    public function geojson_point($id)
    {
        $points = $this->points->geojson_point($id);

        return response()->json($points, 200, [], JSON_NUMERIC_CHECK);
    }

    public function geojson_polylines()
    {
        $polylines = $this->polylines->geojson_polylines();

        return response()->json($polylines, 200, [], JSON_NUMERIC_CHECK);
    }

    public function geojson_polyline($id)
    {
        $polylines = $this->polylines->geojson_polyline($id);

        return response()->json($polylines, 200, [], JSON_NUMERIC_CHECK);
    }

    public function geojson_polygons()
    {
        $polygons = $this->polygons->geojson_polygons();

        return response()->json($polygons, 200, [], JSON_NUMERIC_CHECK);
    }

    public function geojson_polygon($id)
    {
        $polygons = $this->polygons->geojson_polygon($id);

        return response()->json($polygons, 200, [], JSON_NUMERIC_CHECK);
    }

}
