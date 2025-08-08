<?php
define("LOCAL_FOLDER", "framework");
if (in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true)) {  
    // Local development: point to the current `site/` root
    define("BASE_URL", (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . "://" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . "/");
    define("ROOT_PATH", rtrim(dirname(__DIR__), '/') . "/");
} else {
    define("BASE_URL","/web/server/root/path/");
    define("ROOT_PATH",$_SERVER["DOCUMENT_ROOT"] . "/web/server/root/path/");
}

$protocol = strpos(strtolower($_SERVER['SERVER_PROTOCOL']),'https')
                    === FALSE ? 'http' : 'https';
$host     = $_SERVER['HTTP_HOST'];
$script   = $_SERVER['SCRIPT_NAME'];
$params   = $_SERVER['QUERY_STRING'] ?? '';
$currentUrl = $protocol . '://' . $host . $script . ($params !== '' ? ('?' . $params) : '');
$domain    = $_SERVER['SERVER_NAME'];
$root = "$_SERVER[DOCUMENT_ROOT]/";
$path = "$_SERVER[HTTP_HOST]/";
$include_path = ROOT_PATH;
$page_path = $protocol . '://' . $host . $_SERVER['REQUEST_URI'];
$base_path = str_replace("/pages", "", $page_path);

$configPath = ROOT_PATH . "config.php";
if (!file_exists($configPath)) {
    $configPath = dirname(__DIR__) . "/config.php";
}
require_once($configPath);

// Composer autoloader (if present)
$composerAutoload = ROOT_PATH . 'vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}

class helper
{
    function accessibility_links( $position )
	{
		if( $position == 'top' ){
			$link = '
			<p class="sr-only hidden-print"><a id="topanchor" class="skip-to-content" accesskey="c" href="#contentanchor">Skip to main content. [c]</a></p>';
		}
        if( $position == 'assistance' ){
			$link = '
			<p class="sr-only hidden-print"><a id="assistanceanchor" accesskey="m" href="#menuanchor">Next: Business assistance. Select to jump to main menu. [m]</a></p>';
		}
		if( $position == 'menu' ){
			$link = '
			<p class="sr-only hidden-print"><a id="menuanchor" accesskey="case" href="#contentanchor">Next: Main menu. Select to skip to main content [c]</a></p>';
		}
		if( $position == 'content' ){
			$link = '
			<p class="sr-only hidden-print"><a id="contentanchor" accesskey="m" href="#menuanchor">Next: Main Content. Select to skip to main menu [m]</a></p>';
		}
		if( $position == 'end' ){
			$link = '
			<p class="sr-only hidden-print"><a href="#topanchor" accesskey="t">End of page. Select to return to top of page [t]</a></p>';
		}

		return $link;
	}

    function callAPI($method, $url, $data){
       $curl = curl_init();

       switch ($method){
          case "POST":
             curl_setopt($curl, CURLOPT_POST, 1);
             if ($data)
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
             break;
          case "PUT":
             curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
             if ($data)
                curl_setopt($curl, CURLOPT_POSTFIELDS, $data);                              
             break;
          default:
             if ($data)
                $url = sprintf("%s?%s", $url, http_build_query($data));
       }

       // OPTIONS:
       curl_setopt($curl, CURLOPT_URL, $url);
       curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'APIKEY: 111111111111111111111',
          'Content-Type: application/json',
       ));
       curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
       curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

       // EXECUTE:
       $result = curl_exec($curl);
       if(!$result){die("Connection Failure");}
       curl_close($curl);
       return $result;
    }

    function schema_business_type( $type )
	{
		if( $type == 'local' ){
			$business_type = 'itemscope itemtype="http://schema.org/LocalBusiness"';
		}
        /*
        LocalBusiness
            AnimalShelter
            Apartment
            AutomotiveBusiness
                AutoBodyShop
                AutoDealer
                AutoPartsStore
                AutoRental
                AutoRepair
                AutoWash
                GasStation
                MotorcycleDealer
                MotorcycleRepair
            ChildCare
            Dentist
            DryCleaningOrLaundry
            EmergencyService
                FireStation
                Hospital
                PoliceStation
            EmploymentAgency
            EntertainmentBusiness
                AdultEntertainment
                AmusementPark
                ArtGallery
                Casino
                ComedyClub
                MovieTheater
                NightClub
            FinancialService
                AccountingService
                AutomatedTeller
                BankOrCreditUnion
                InsuranceAgency
            FoodEstablishment
                Bakery
                BarOrPub
                Brewery
                CafeOrCoffeeShop
                Distillery
                FastFoodRestaurant
                IceCreamShop
                Restaurant
                Winery
            GovernmentOffice
            PostOffice
            HealthAndBeautyBusiness
                BeautySalon
                DaySpa
                HairSalon
                HealthClub
                NailSalon
                TattooParlor
            HomeAndConstructionBusiness
                Electrician
                GeneralContractor
                HVACBusiness
                HousePainter
                Locksmith
                MovingCompany
                Plumber
                RoofingContractor
            InternetCafe
            LegalService
            Attorney
            Notary
            Library
            LodgingBusiness
                BedAndBreakfast
                Campground
                Hostel
                Hotel
                Motel
                Resort
            MedicalBusiness
                CommunityHealth
                Dentist
                Dermatology
                DietNutrition
                Emergency
                Geriatric
                Gynecologic
                MedicalClinic
                Midwifery
                Nursing
                Obstetric
                Oncologic
                Optician
                Optometric
                Otolaryngologic
                Pediatric
                Pharmacy
                Physician
                Physiotherapy
                PlasticSurgery
                Podiatric
                PrimaryCare
                Psychiatric
                PublicHealth
            ProfessionalService
            RadioStation
            RealEstateAgent
            RecyclingCenter
            SelfStorage
            ShoppingCenter
            SportsActivityLocation
                BowlingAlley
                ExerciseGym
                GolfCourse
                HealthClub
                PublicSwimmingPool
                SkiResort
                SportsClub
                StadiumOrArena
                TennisComplex
            Store
                AutoPartsStore
                BikeStore
                BookStore
                ClothingStore
                ComputerStore
                ConvenienceStore
                DepartmentStore
                ElectronicsStore
                Florist
                FurnitureStore
                GardenStore
                GroceryStore
                HardwareStore
                HobbyShop
                HomeGoodsStore
                JewelryStore
                LiquorStore
                MensClothingStore
                MobilePhoneStore
                MovieRentalStore
                MusicStore
                OfficeEquipmentStore
                OutletStore
                PawnShop
                PetStore
                ShoeStore
                SportingGoodsStore
                TireShop
                ToyStore
                WholesaleStore
            TelevisionStation
            TouristInformationCenter
            TravelAgency
         */

        /*
        Type: The type of the business, according to Schema.org (see list above)
        Place: Information about the location
        Name: The name of the location
        URL: The URL corresponding to the location
        Image: The Logo of the location
        Address: The address of the location
        Street
        City
        Region
        Postal Code
        Country
        OpeningHoursSpecification: A list of the opening hours for the location per day
        Geo: The geo-coordinates of the location
        Latitude
        Longitude
        Logo: The logo of the location, from the “logo” field in Knowledge Manager
        Phone Number: The phone number corresponding to the location
        SameAs: URL of a reference Web page that unambiguously indicates the item’s identity. (Yext currently only supports SameAs for Facebook)
        MakesOffer: A list of all products and services offered by a business. From the Product and Services fields in Knowledge Manager
        PaymentAccepted: A list of a payment types accepted by the business. From PaymentAccepted field in Knowledge Manager.
         */

		return $business_type;
	}
}

/* Put into top of file for debugging. Use require to catch error
register_shutdown_function(
    function () {
        echo "<pre>";
        $error = error_get_last();
        var_dump($error);
    }
);

Catch logs in terminal:
tail -f /Applications/MAMP/logs/php_error.log
*/

$helper = new helper();