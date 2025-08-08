<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Administration Page</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/ajaxsearch.js"></script>
    <script src="https://code.jquery.com/jquery-2.1.4.js"></script>
</head>

<body>
<?php
$name = $location = $name = $output = $tmp_name = $without_ext = $xml = $xmlfile = $if_lpage = '';
ini_set('max_execution_time', 600);
ini_set('memory_limit', '3G'); // or you could use 1G
error_reporting(E_ERROR | E_WARNING | E_PARSE | E_NOTICE);
error_reporting(-1);
error_reporting(E_ALL);

/*if (isset($_FILES["file"]["name"])) {

    $name = $_FILES["file"]["name"];
    $without_ext = preg_replace('/\\.[^.\\s]{3,4}$/', '', $name);
    $tmp_name = $_FILES['file']['tmp_name'];
    $error = $_FILES['file']['error'];
    mkdir( 'uploads/' . $without_ext );

    if (!empty($name)) {
        $location = 'uploads/' . $without_ext . '/';

        if  (move_uploaded_file($tmp_name, $location.$name)){
            echo '<p class="btn btn-success">Successfully Uploaded</p>';
        }

    } else {
        echo 'Please choose a file';
    }
} */

// Get the contents of the JSON file 
$json_file = file_get_contents("json/data.json");
$json = json_decode($json_file);
//var_dump($options['contact'][0]['firstName']);

// https://gist.github.com/iufer/3319129
/*if(!empty($_GET)){
  // Here we check if there is data sent via GET
  // we tear GET apart and rebuild the data using the keys and the order of the values
  // this will result in an array identical to the one we decoded from the file
  $json = array();
  foreach($_GET as $key=>$values){
    foreach($values as $i=>$value){
      $json[$i][$key] = $value;
    }
  }
  // encode the array to json string and save
  $json_out = json_encode($json);
  file_put_contents($json_file, $json_out);
  
  // display just for fun
  echo "<pre>$json_out</pre>";
} 
// building the form
echo "<form action='index.php' method='get'>";
foreach($json as $i=>$user){    
  echo "<fieldset>";
    foreach($user as $key=>$value){
      // this uses a nice php feature that automatically puts the GET values into an array
      // the name attribute here is used with a bracket set [] to tell php to save these into array
      echo "<label>$key</label><input type='text' name='". $key ."[]' value='$value' /><br>";
    }
  echo "</fieldset>";
}
echo "<input type='submit' value='Save' />";
echo "</form>";
*/
echo "<pre>";
var_dump();
echo "</pre>";
?>
<div class="container">
    <div class="row flex-xl-nowrap my-4">
        <div class="col-lg-3">
            
        </div>
        <div class="col-lg-9">
            <section id="main" class="my-4" style="width:100%;clear:both;">
                <div id="accordion" role="tablist">
                    <div class="card">
                        <div class="card-header" role="tab" id="headingOne">
                            <h5 class="mb-0">
                                <a data-toggle="collapse" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                JSON data
                                </a>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" role="tabpanel" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body p-3">
                                <form action="process.php" method="POST">
                                  First name:<br>
                                  <input type="text" name="firstName" value="<?php echo $json[0]->firstName; ?>">
                                  <br><br/>
                                  Last name:<br>
                                  <input type="text" name="lastName" value="<?php echo $json[0]->lastName; ?>">
                                  <br><br>
                                    
                                  Email:<br>
                                  <input type="text" name="email" value="<?php echo $json[0]->email; ?>">
                                  <br><br>
                                    
                                  Mobile:<br>
                                  <input type="text" name="mobile" value="<?php echo $json[0]->mobile; ?>">
                                  <br><br>
                                    
                                    
                                  <input type="submit" value="Submit">
                                </form>
                            </div>
                        </div>
                    </div><!-- end .card -->
                    <div class="card">
                        <div class="card-header" role="tab" id="headingTwo">
                            <h5 class="mb-0">
                                <a class="collapsed" data-toggle="collapse" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Indesign Helpers
                                </a>
                            </h5>
                        </div>
                        <div id="collapseTwo" class="collapse" role="tabpanel" aria-labelledby="headingTwo" data-parent="#accordion">
                            <div class="card-body p-3">
                                <h3>Variables XML</h3>
                                
                            </div>
                        </div>
                    </div><!-- end .card -->
                    <div class="card">
                        <div class="card-header" role="tab" id="headingThree">
                            <h5 class="mb-0">
                                <a class="collapsed" data-toggle="collapse" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Joomla Helpers
                                </a>
                            </h5>
                        </div>
                        <div id="collapseThree" class="collapse" role="tabpanel" aria-labelledby="headingThree" data-parent="#accordion">
                            <div class="card-body p-3">
                                
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header" role="tab" id="headingFour">
                            <h5 class="mb-0">
                                <a class="collapsed" data-toggle="collapse" href="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Video Info
                                </a>
                            </h5>
                        </div>
                        <div id="collapseFour" class="collapse" role="tabpanel" aria-labelledby="headingFour" data-parent="#accordion">
                            <div class="card-body p-3">
                                <h2>Video info:</h2>
                                
                            </div>
                        </div>
                    </div><!-- end .card -->
                    <div class="card">
                        <div class="card-header" role="tab" id="headingFive">
                            <h5 class="mb-0">
                                <a class="collapsed" data-toggle="collapse" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                Content Layouts
                                </a>
                            </h5>
                        </div>
                        <div id="collapseFive" class="collapse" role="tabpanel" aria-labelledby="headingFive" data-parent="#accordion">
                            <div class="card-body p-3">
                                
                            </div>
                        </div>
                    </div><!-- end .card -->
                    <div class="card">
                        <div class="card-header" role="tab" id="headingSix">
                            <h5 class="mb-0">
                                <a class="collapsed" data-toggle="collapse" href="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                Markdown
                                </a>
                            </h5>
                        </div>
                        <div id="collapseSix" class="collapse" role="tabpanel" aria-labelledby="headingSix" data-parent="#accordion">
                            <div class="card-body p-3">
                                
                            </div>
                        </div>
                    </div><!-- end .card -->
                    <div class="card">
                        <div class="card-header" role="tab" id="headingSeven">
                            <h5 class="mb-0">
                                <a class="collapsed" data-toggle="collapse" href="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                Email proof to author
                                </a>
                            </h5>
                        </div>
                        <div id="collapseSeven" class="collapse" role="tabpanel" aria-labelledby="headingSeven" data-parent="#accordion">
                            <div class="card-body p-3" style="font-size:12px; font-family:Arial, sans, serif;">
                                
                            </div>
                        </div>
                    </div><!-- end .card -->
                    <div class="card">
                        <div class="card-header" role="tab" id="headingEight">
                            <h5 class="mb-0">
                                <a class="collapsed" data-toggle="collapse" href="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                Email author after no response
                                </a>
                            </h5>
                        </div>
                        <div id="collapseEight" class="collapse" role="tabpanel" aria-labelledby="headingEight" data-parent="#accordion">
                            <div class="card-body p-3" style="font-size:12px; font-family:Arial, sans, serif;">
                                
                            </div>
                        </div>
                    </div><!-- end .card -->
                    <div class="card">
                        <div class="card-header" role="tab" id="headingNine">
                            <h5 class="mb-0">
                                <a class="collapsed" data-toggle="collapse" href="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                                Email author(s) after publication
                                </a>
                            </h5>
                        </div>
                        <div id="collapseNine" class="collapse" role="tabpanel" aria-labelledby="headingNine" data-parent="#accordion">
                            <div class="card-body p-3" style="font-size:12px; font-family:Arial, sans, serif;">
                                
                            </div>
                        </div>
                    </div><!-- end .card -->
                    <div class="card">
                        <div class="card-header" role="tab" id="headingTen">
                            <h5 class="mb-0">
                                <a class="collapsed" data-toggle="collapse" href="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
                                Notes
                                </a>
                            </h5>
                        </div>
                        <div id="collapseTen" class="collapse" role="tabpanel" aria-labelledby="headingTen" data-parent="#accordion">
                            <div class="card-body p-3" style="font-size:12px; font-family:Arial, sans, serif;">
                                
                            </div>
                        </div>
                    </div><!-- end .card -->
                </div><!-- end #accordian -->
            </section>
        </div>
    </div>
</div>

<?php
  /*file_put_contents( 'uploads/' . $without_ext . '/' . $without_ext .'.md', $markdown);
  file_put_contents( 'uploads/' . $without_ext . '/' . $without_ext .'-variables.xml', $indesign_xml );*/
?>
<script src="js/jquery-3.2.1.slim.min.js"></script>
<script src="js/scripts.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
