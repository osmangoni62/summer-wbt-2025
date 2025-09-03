
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doner Required Information</title>
     <link rel="stylesheet" type="text/css" href="../form/form.css">
</head>
<body>
    <?php
    $fnameErr = $lnameErr = $companyErr= $emailErr = $addressErr = $zipErr = $amountErr = "";
    $fname = $lname = $email = $company = $address= $address = $city = $state = $zip = $country = $phone = $fax = $donation = $otherAmount = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    function test_input($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    if (empty($_POST["fname"])) {
        $fnameErr = "First name is required";
    } else {
        $fname = test_input($_POST["fname"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/",$fname)) {
            $fnameErr = "Only letters and spaces allowed";
        }
    }

    if (empty($_POST["lname"])) {
        $lnameErr = "Last name is required";
    } else {
        $lname = test_input($_POST["lname"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/",$lname)) {
            $lnameErr = "Only letters and spaces allowed";
        }
    }

    if (empty($_POST["company"])) {
        $companyErr = "company name is required";
    } 
    else {
        $lname = test_input($_POST["company"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/",$company)) {
            $companyErr = "Only letters and spaces allowed";
        }
    }
    if (empty($_POST["address"])) {
        $addressErr = "Address is required";
    } else {
        $address1 = test_input($_POST["address"]);
    }
    if (empty($_POST["zip"])) {
        $zipErr = "Zip code required";
    } else {
        $zip = test_input($_POST["zip"]);
        if (!preg_match("/^[0-9]{4,10}$/",$zip)) {
            $zipErr = "Invalid zip code";
        }
    }

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }
     if (empty($_POST["amount"])) {
        $amountErr = "Please select donation amount";
    } else {
        $donation = test_input($_POST["amount"]);
    }
    }
    ?>
<br>
<h3>Donor Information</h3>
<p><span class="error">* required field</span></p>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    
      <div class="form-group">
  <label><strong>First Name*</strong></label>
  <input type="text" name="fname" value="<?php echo $fname;?>">
  <span class="error">* <?php echo $fnameErr;?></span>
  </div>


   <div class="form-group">
  <label><strong>Last Name*</strong></label>
  <input type="text" name="lname" value="<?php echo $lname;?>">
  <span class="error">* <?php echo $lnameErr;?></span>
  </div>

   <div class="form-group">
  <label><strong>Company</strong></label>
  <input type="text" name="company" value="<?php echo $company;?>">
  <span class="error">* <?php echo $companyErr;?></span>
  </div>

  <div class="form-group">
  <label><strong>Address 1*</strong></label>
  <input type="text" name="address" value="<?php echo $address;?>">
  <span class="error">* <?php echo $addressErr;?></span>
</div>

<div class="form-group">
  <label><strong>Address 2</strong></label>
  <input type="text" name="address" value="<?php echo $address;?>">
</div>

   <div class="form-group">
  <label><strong>City</strong></label>
  <input type="text" name="city" value="<?php echo $city;?>">
</div>
  
   <div class="form-group">
   
 <label for="state"><strong>State*</strong></label>
<select id="state" name="state">

    
  <option value="New York" selected>New York</option>
   <option value="Newjashri" selected>Newjashri</option>
   <option value="Washington" selected>Washington</option>
  </select>
    
  </div>

  <div class="form-group">
  <label><strong>Zip Code*</strong></label>
  <input type="text" name="zip" value="<?php echo $zip;?>">
  <span class="error">* <?php echo $zipErr;?></span>
</div>

    <div class="form-group">
   
   <label for="state"><strong>Country*</strong></label>
<select id="state" name="country">
  <option value="">Select a Country</option>
  <option value="Bangladesh">Bangladesh</option>
  <option value="Canda">Canada</option>
  <option value="Australia">Australia</option>
  <option value="Japan">Japan</option>
</select>
    </div>

<div class="form-group">
    <label for="state"><strong>Phone</strong></span></label>
    <input type="number"id="number">
  </div>

  <div class="form-group">
    <label for="state"><strong>Fax</strong></label>
    <input type="Fax">
  </div>

  <div class="form-group">
  <label><strong>Email*</strong></label>
  <input type="text" name="email" value="<?php echo $email;?>">
  <span class="error">* <?php echo $emailErr;?></span>
</div>
<div class="form-group">
  <label><strong>Donation Amount*</strong></label><br>
  <input type="radio" name="amount" value="50" <?php if($donation=="50") echo "checked";?>> $50
  <input type="radio" name="amount" value="100" <?php if($donation=="100") echo "checked";?>> $100
  <input type="radio" name="amount" value="250" <?php if($donation=="250") echo "checked";?>> $250
  <input type="radio" name="amount" value="other" <?php if($donation=="other") echo "checked";?>> Other
  <span class="error">* <?php echo $amountErr;?></span>
</div>
  <div class="form-group">

     <label for="Amount"> (check a button or type in your amount)</label>
   </div>
    <div class="form-group">
            <label for="otherAmount"> <strong >Other Amount </strong></label>
            <input type="text" id="otherAmount">
        </div>

<br>
<div class="form-group">

     <label for="Amount"><strong>Recurring Donation</strong><br>(check if yes)</label> <br>
     
   <br>
             <input type="checkbox"> I am interested in giving on a regular basis.
       
  </div>

<div class="form-group">
    <label for="name">Monthly Credit Card $ </label>
    <input type="number"> <label for="number">For </label>
     <input type="number">Months
  </div>
  
  <h3>
    <Strong>Honorarium and Memorial Donation Information</Strong>
  </h3>
    
<div class="form-group">
   <label class="donation-label"><strong>I would like to make this donation</strong></label>

            <label class="radio-option">
                <input type="radio" name="ghr" value="To Honor"> To Honor
            </label>

            <label class="radio-option">
                <input type="radio" name="gh" value="In Memory of"> In Memory of
            </label>

            
  </div>

<div class="form-group">
    <label for="Address"><Strong>Name</Strong></label>
    <input type="text" id="Address">
  </div>
  <div class="form-group">
    <label for="Address"><Strong>Acknowledge Donation to</Strong></label>
    <input type="text" id="Address">
  </div>
  <div class="form-group">
    <label for="Address"><Strong>Address</Address></Strong></label>
    <input type="text" id="Address">
  </div>
  <div class="form-group">
    <label for="Address"><Strong>City</Strong></label>
    <input type="text" id="Address">
  </div>
  
 <div class="form-group">
   
   <label for="state"><strong>State</strong></label>
<select id="state" name="state">
   <option value="New York" selected>New York</option>
   <option value="Newjashri" selected>Newjashri</option>
   <option value="Washington" selected>Washington</option>
  
</select>
    </div>

    <div class="form-group">
    <label for="Address"><Strong>Zip</Strong></label>
    <input type="number" id="Address">
  </div>

  <h3>Additional Information</h3>
  please enter your name, Company or organization as you would like it to appear in our publications:
  
    <div class="form-group">
    <label for="Address"><Strong>Name</Strong></label>
    <input type="text" id="Address">
  </div>

<div class="form-group">
    <h4><label for=""><input type="checkbox"> I would like my gift to remain anonymous.</label><br>

  <label for=""><input type="checkbox"> My employer offers a matching gift program. I will mail the matching gift form.</label><br>
             
   <label for=""><input type="checkbox">Please save the cost of acknowledging this gift by not mailing a thank you letter.</label><br>
       
  </div>

<div class="form-group">
            <label for="comments"><strong>Comments</strong>(Please type any questions or feedback here)</label>
            <textarea id="comments" rows="4" cols="40"></textarea>
        </div>
  <div class="form-group">
            <label>
 
                <b>How may we contact you?</b>
            </label>
            <h4>
            <input type="checkbox"> Email<br>
            <input type="checkbox"> Postal Mail<br>
            <input type="checkbox"> Telephone<br>
            <input type="checkbox"> Fax<br>
            </h4>
        </div>

<div class="form-group">

    <b>I would like to receive newsletters and information about special events by: <b>

      
             <label for=""><input type="checkbox"> Email</label>
             <label for=""><input type="checkbox"> Postal Mail</label><br>
             
       
  </div>

<div class="form-group">

    <label for=""><input type="checkbox">I would like information about volunteering</label>
           
             
  </div>


  <label for=""> <input type="submit" value="Register">
  <input type="reset">
 </label><br>
  
  <h4>Donate online with confidence. You are a secure server.</h4> 
  <h4>If you have any problems or questions, please contact support.</h4>



    </form>
    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && !$fnameErr && !$lnameErr && !$emailErr && !$addressErr && !$zipErr && !$amountErr) {
    echo "<h2>Your Input:</h2>";
    echo "Name: $fname $lname<br>";
    echo "Email: $email<br>";
    echo "company $company<br>";
    echo "Address: $address $address, $city, $state, $zip, $country<br>";
    }
?>
</body>
</html>