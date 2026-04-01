<?php
include_once '../config/Database.php';
include_once '../model/totaltest.php';

class TestController {
    private $testModel;

    public function __construct() {
        $this->testModel = new TotalTests();
    }

    public function handleRequest() {
       
        $search = isset($_GET['search']) ? $_GET['search'] : "";
        $status = isset($_GET['status']) ? $_GET['status'] : "";

        return $this->testModel->searchRequests($search, $status);
    }

public function createTest() {
    if (isset($_POST['add_test'])) {
        $result = $this->testModel->addTestRequest($_POST);
        if ($result) {
            header("Location: totaltestrequest.php?msg=success");
        } else {
            return "Error: Database mein data save nahi hua.";
        }
    }
}
}
?>