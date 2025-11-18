<?php
require_once('header.php'); 
$title = "資管一日營 - 活動報名系統";


if (!isset($_SESSION['account']) ) {
    header("Location: login.php");
}

// 處理表單提交
if ($_SERVER['REQUEST_METHOD'] === 'POST' ) {
    $money = 0;
    $message = "";
    
    if ($_SESSION["user_type"] == "student") {
        echo "<div class=\"alert alert-info text-center\">";
        echo htmlspecialchars($_SESSION["user_type"]);
        
        // 檢查場次選擇
        if (isset($_POST["sessions"])) {
            foreach ($_POST["sessions"] as $session) {
                if ($session === 'morning') {                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               
                    echo "，上午場";
                    $money += 150;
                } elseif ($session === 'afternoon') {
                    echo "，下午場";
                    $money += 100;
                }
            }
        }
        
        // 檢查午餐選擇
        if (isset($_POST['lunch']) && $_POST['lunch'] === 'with_lunch') {
            echo "，需要午餐";
            $money += 50;
        }
        
        echo "，總費用：" . $money . "元";
        echo "</div>";
    } else {
        // 教職員免費
        echo "<div class=\"alert alert-success text-center\">";
        echo htmlspecialchars($_SESSION["user_name"]) . "，教職員免費參加！";
        echo "</div>";
    }
}


// 設定預設值
$name = $_POST['name'] ?? '';

$status = $_POST['status'] ?? 'faculty';
$sessions = $_POST['sessions'] ?? [];
$lunch = $_POST['lunch'] ?? 'without_lunch';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">資管一日營報名</h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3" id="studentOptions">
                            <label class="form-label">場次選擇：</label><br/>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sessions[]" id="morning" 
                                       value="morning" <?= in_array('morning', $sessions) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="morning">上午場 ($150)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sessions[]" id="afternoon" 
                                       value="afternoon" <?= in_array('afternoon', $sessions) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="afternoon">下午場 ($100)</label>
                            </div>
                            
                            <div class="mb-3 mt-3">
                                <label class="form-label">午餐選擇：</label><br/>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="lunch" id="with_lunch" 
                                           value="with_lunch" <?= $lunch === 'with_lunch' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="with_lunch">用餐 ($50)</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="lunch" id="without_lunch" 
                                           value="without_lunch" <?= $lunch === 'without_lunch' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="without_lunch">不用餐</label>
                                </div>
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
                        <li>✓ 學生上午場:150元</li>
                        <li>✓ 學生下午場:100元</li>
                        <li>✓ 學生午餐:50元</li>
                        <li>✓ 可同時選擇多個場次</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php" ?>