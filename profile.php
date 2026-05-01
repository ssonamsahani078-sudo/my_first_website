<?php
// DATABASE CONNECTION
$conn = mysqli_connect("localhost","root","","smarthomeservice");
if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}

// START SESSION
session_start();
$_SESSION['user_id'] = 1; // demo logged in user

$viewer_id = $_SESSION['user_id'];
$profile_id = isset($_GET['id']) ? $_GET['id'] : 2; // profile id from URL or default 2

// CHECK IF THIS USER HAS ALREADY UNLOCKED
$q = mysqli_query($conn,"SELECT * FROM profile_unlock 
WHERE viewer_id='$viewer_id' AND profile_id='$profile_id'");

// GET PROFILE USER NAME
$user = mysqli_query($conn,"SELECT name FROM users WHERE id='$profile_id'");
$data = mysqli_fetch_assoc($user);

if($data && isset($data['name'])){
    $name = $data['name'];
}else{
    die("User not found. Please check database and profile id.");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<style>
body{font-family:Arial; text-align:center; margin-top:50px;}
.locked-name{color:red; cursor:pointer;}
.modal{display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;}
.modal-content{background:white; padding:30px; border-radius:10px;}
input{display:block; margin:10px auto; padding:10px; width:200px;}
button{padding:10px 20px; cursor:pointer;}
</style>
</head>
<body>

<h2>User Profile</h2>

<?php
if(mysqli_num_rows($q) > 0){
    echo "<h3>$name</h3>";
}else{
    $masked = substr($name,0,1) . "****";
    echo "<h3 class='locked-name' onclick='openModal()'>$masked</h3>";
}
?>

<div id="unlockModal" class="modal">
  <div class="modal-content">
    <h3>Unlock Profile</h3>
    <input type="text" id="name" placeholder="Your Name">
    <input type="text" id="phone" placeholder="Phone Number">
    <button onclick="unlockProfile()">Submit</button>
  </div>
</div>

<script>
let profile_id = <?php echo $profile_id; ?>;

function openModal(){
    document.getElementById("unlockModal").style.display="flex";
}

function unlockProfile(){
    let name = document.getElementById("name").value;
    let phone = document.getElementById("phone").value;

    if(name === "" || phone === ""){
        alert("Please fill all fields");
        return;
    }

    fetch("unlock.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"name="+encodeURIComponent(name)+"&phone="+encodeURIComponent(phone)+"&profile_id="+profile_id
    })
    .then(res=>res.text())
    .then(data=>{
        location.reload();
    });
}
</script>
</body>
</html>