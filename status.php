<?php
require_once('header.php'); 
$title = "迎新茶會 - 活動報名系統";

if (!isset($_SESSION['account']) ){
    header("Location: login.php");
}

// 處理表單提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<div class=\"alert alert-info text-center\">";

    if (isset($_SESSION['user_name'])) {
        echo htmlspecialchars($_SESSION["user_name"]);
        
        // 顯示用餐選擇
        if (isset($_POST['meal'])) {
            if ($_POST['meal'] === 'with_meal') {
                echo "，需要用餐";
            } else {
                echo "，不用餐";
            }
        }
        
        // 計算費用
        if (isset($_SESSION['user_type'])) {
            if ($_SESSION["user_type"] == "student") {
                if (isset($_POST['meal']) && $_POST['meal'] === 'with_meal') {
                    echo "，費用：60元";
                } else {
                    echo "，費用：0元";
                }
            } else {
                echo "，費用：0元";
            }
        }
    }
    echo "</div>";
}

// 設定預設值
$name = $_POST['name'] ?? '';
$status = $_POST['status'] ?? 'faculty';
$meal = $_POST['meal'] ?? 'without_meal';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">迎新茶會報名</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3" id="mealSection">
                            <label class="form-label">用餐選擇：</label><br/>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="meal" id="with_meal" 
                                       value="with_meal" <?= $meal === 'with_meal' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="with_meal">用餐 (60元)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="meal" id="without_meal" 
                                       value="without_meal" <?= $meal === 'without_meal' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="without_meal">不用餐 (免費)</label>
                            </div>
                        </div>
                        
                        <div class="pt-2">
                            <button type="submit" class="btn btn-primary">提交報名</button>
                            <a href="index.php" class="btn btn-secondary">返回首頁</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- 費用說明 -->
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">費用說明</h5>
                    <ul class="list-unstyled">
                        <li>✓ 教職員：完全免費</li>
                        <li>✓ 學生用餐:60元</li>
                        <li>✓ 學生不用餐：免費</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php" ?>