<?php
    function get_category_names(){
        return \App\Models\Category::distinct()->pluck('category_name');
    }

    function get_subcategory_names(){
        return \App\Models\Subcategory::distinct()->pluck('subcategory_name');
    }

    function get_unit_of_measurement(){
        return \App\Models\UnitOfMeasurement::distinct()->pluck('unit_type');
    }

    function get_service_name(){
        return \App\Models\Service::distinct()->pluck('service_name');
    }

    function get_service_rate(){
        return \App\Models\Service::distinct()->pluck('rate');
    }

