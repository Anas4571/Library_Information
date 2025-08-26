<?php

function get_user_count()
{
  global $connection;
  $user_count = "";
  $query = "select count(*) as users_count from users";
  $result = mysqli_query($connection, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $user_count = $row['users_count'];
  }
  return ($user_count);
}

function get_book_count()
{
  global $connection;
  $query = "select count(*) as book_count from books";
  $result = mysqli_query($connection, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $book_count = $row['book_count'];
  }
  return ($book_count);
}

function get_category_count()
{
  global $connection;
  $query = "select count(*) as category_count from categories";
  $result = mysqli_query($connection, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $category_count = $row['category_count'];
  }
  return ($category_count);
}

function get_author_count()
{
  global $connection;
  $query = "select count(*) as author_count from authors";
  $result = mysqli_query($connection, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $author_count = $row['author_count'];
  }
  return ($author_count);
}

function get_issued_book_count()
{
  global $connection;
  $query = "select count(*) as issued_book_count from issued_books";
  $result = mysqli_query($connection, $query);
  if ($row = mysqli_fetch_assoc($result)) {
    $issued_book_count = $row['issued_book_count'];
  }
  return ($issued_book_count);
}
