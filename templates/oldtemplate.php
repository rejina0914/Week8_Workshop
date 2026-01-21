<?php
$users = [
    ['name' => 'Ram', 'role' => 'admin'],
    ['name' => 'Robert', 'role' => 'user'],
];
echo $twig -> render ('users.twig',[
    'users' => $users
])
?>

<!DOCTYPE html>
<html>
<body>

<?php 
foreach ($users as $user) {
    echo "<h1>Welcome " . htmlspecialchars($user['name']) . "</h1>";

    if ($user['role'] === 'admin') {
        echo "<button>Delete</button>";
    }
} 
?>

</body>
</html>