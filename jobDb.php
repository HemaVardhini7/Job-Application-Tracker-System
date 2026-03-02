<?php
class Job
{
   public $conn;
   public $servername = "localhost";
   public $username = "root";
   public $password = "";
   public $dbname = "jobtracker";

   function __construct()
   {
      $this->conn = new mysqli($this->servername,$this->username,$this->password,$this->dbname);
      if($this->conn)
      {
         return true;
      }
      else
      {
         return false;
      }
   }

   function insertstudent($name,$email,$password)
   {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
      $insert = "insert into users (name,email,password) values('$name', '$email','$hashedPassword')";
      return $this->conn->query($insert);
   }

   function login($email,$password)
   {
      $check = "SELECT * FROM users WHERE email='$email'";
      $result = $this->conn->query($check);
      return $result;
   }
   function emailExists($email)
    {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }



    function insertJob($user_id, $company, $role, $location, $date_applied, $status)
    {
      $insert = "INSERT INTO jobs (user_id, company, role, location, date_applied, status) VALUES ('$user_id', '$company', '$role', '$location', '$date_applied', '$status')";
      return $this->conn->query($insert);
    }

    public function searchJobs($user_id, $company, $status)
   {
      $query = "SELECT * FROM jobs WHERE user_id = '$user_id'";

      if(!empty($company)) {
         $query .= " AND company LIKE '%$company%'";
      }

      if(!empty($status)) {
         $query .= " AND status = '$status'";
      }

      $query .= " ORDER BY created_at DESC";

      return $this->conn->query($query);
}

    function getJobById($id, $user_id)
    {
      $query = "SELECT * FROM jobs WHERE id = '$id' AND user_id = '$user_id'";
      $result = $this->conn->query($query);
      return $result->fetch_assoc();
    }

    function updateJob($id, $user_id, $company, $role, $location, $date_applied, $status, $notes)
    {
      $query = "UPDATE jobs SET company='$company', role='$role', location='$location', date_applied='$date_applied', status='$status' WHERE id=? AND user_id=?";
      return $this->conn->query($query);
        
    }

    function deleteJob($id, $user_id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM jobs WHERE id = ? AND user_id = ?"
        );
        $stmt->bind_param("ii", $id, $user_id);
        return $stmt->execute();
    }


    function countByStatus($user_id, $status = '')
    {
        if ($status === '') {
            $stmt = $this->conn->prepare(
                "SELECT COUNT(*) AS cnt FROM jobs WHERE user_id = ?"
            );
            $stmt->bind_param("i", $user_id);
        } else {
            $stmt = $this->conn->prepare(
                "SELECT COUNT(*) AS cnt FROM jobs WHERE user_id = ? AND status = ?"
            );
            $stmt->bind_param("is", $user_id, $status);
        }
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int) $row['cnt'];
    }
}


?>