<?php
include 'db_connect.php';

$method = $_SERVER['REQUEST_METHOD'];
$request = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '/';

switch ($request) {

 case '/books':

 if ($method == 'GET') {

 $result = $conn->query("SELECT * FROM books ORDER BY created_at DESC");

 $books = [];

 while ($row = $result->fetch_assoc()) {
  $books[] = $row;
 }

 echo json_encode($books);

 }

 elseif ($method == 'POST') {

 $input = json_decode(file_get_contents('php://input'), true);

 if (!isset($input['title']) || !isset($input['author'])) {
  http_response_code(400);
  echo json_encode(["error" => "Title and author are required"]);
  exit();
 }

 $title = $input['title'];
 $author = $input['author'];
 $year = isset($input['year']) ? $input['year'] : null;

 $stmt = $conn->prepare("INSERT INTO books (title, author, year) VALUES (?, ?, ?)");

 $stmt->bind_param("ssi", $title, $author, $year);

 if ($stmt->execute()) {
  http_response_code(201);
  echo json_encode(["message" => "Book added successfully", "id" => $stmt->insert_id]);
 }

 else {
  http_response_code(500);
  echo json_encode(["error" => "Failed to add book"]);
 }

 $stmt->close();

 }

 else {
 http_response_code(405);
 echo json_encode(["error" => "Method not allowed"]);
 }

 break;

 default:
 http_response_code(404);
 echo json_encode(["error" => "Endpoint not found"]);
 break;
}

$conn->close();
?>
