<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "config.php";

$action = $_GET["action"] ?? "";
$conn = db();

function body() {
    $data = json_decode(file_get_contents("php://input"), true);
    return $data ? $data : $_POST;
}

# 1) DANH MỤC CHUNG (CLB, TRẬN ĐẤU, CẦU THỦ)

if ($action === "clubs_list") {
    $rs = $conn->query("SELECT * FROM clubs ORDER BY name");
    echo json_encode(["success" => true, "data" => $rs->fetch_all(MYSQLI_ASSOC)]);
    exit;
}

if ($action === "matches_list") {
    $sql = "SELECT m.*, 
            c1.name AS home_club, 
            c2.name AS away_club
            FROM matches m
            LEFT JOIN clubs c1 ON m.home_club_id = c1.id
            LEFT JOIN clubs c2 ON m.away_club_id = c2.id";
    $rs = $conn->query($sql);
    echo json_encode(["success" => true, "data" => $rs->fetch_all(MYSQLI_ASSOC)]);
    exit;
}

if ($action === "players_by_club") {
    $club_id = intval($_GET["club_id"]);
    $sql = "SELECT p.*, c.name AS club_name
            FROM players p
            LEFT JOIN clubs c ON p.club_id = c.id
            WHERE p.club_id = $club_id
            ORDER BY p.full_name";
    $rs = $conn->query($sql);
    $players = $rs->fetch_all(MYSQLI_ASSOC);

    foreach ($players as &$p) {
        $pid = intval($p["id"]);
        $check = $conn->query("SELECT COUNT(*) FROM registration_details WHERE player_id = $pid")->fetch_row()[0];
        $p["registered"] = $check > 0;
    }

    echo json_encode(["success" => true, "data" => $players]);
    exit;
}

# ============================================================
# 2) QUẢN LÝ CẦU THỦ (Thêm, Sửa, Xóa)
# ============================================================

if ($action === "players_list") {
    $sql = "SELECT p.*, c.name AS club_name 
            FROM players p 
            LEFT JOIN clubs c ON p.club_id = c.id";
    $rs = $conn->query($sql);
    echo json_encode(["success" => true, "data" => $rs->fetch_all(MYSQLI_ASSOC)]);
    exit;
}

if ($action === "player_add" || $action === "add_player") {
    $d = body();
    $code = $conn->real_escape_string($d["player_code"]);
    $name = $conn->real_escape_string($d["full_name"]);
    $pos  = $conn->real_escape_string($d["position"]);
    $club = intval($d["club_id"]);

    $ok = $conn->query("INSERT INTO players (player_code, full_name, position, club_id)
                        VALUES ('$code','$name','$pos',$club)");

    echo json_encode(["success" => $ok ? true : false, "error" => $ok ? null : $conn->error]);
    exit;
}

if ($action === "player_update") {
    $d = body();
    $id   = intval($d["id"]);
    $code = $conn->real_escape_string($d["player_code"]);
    $name = $conn->real_escape_string($d["full_name"]);
    $pos  = $conn->real_escape_string($d["position"]);

    $ok = $conn->query("UPDATE players 
                        SET player_code='$code', full_name='$name', position='$pos'
                        WHERE id=$id");

    echo json_encode(["success" => $ok ? true : false, "error" => $ok ? null : $conn->error]);
    exit;
}

if ($action === "player_delete" || $action === "delete_player") {
    $id = intval($_GET["id"]);
    $conn->query("DELETE FROM registration_details WHERE player_id = $id");
    $ok = $conn->query("DELETE FROM players WHERE id=$id");
    echo json_encode(["success" => $ok ? true : false, "error" => $ok ? null : $conn->error]);
    exit;
}


# 3) ĐĂNG KÝ THI ĐẤU (có role starter/sub)

if ($action === "registration_add") {
    $d = body();
    $match_id = intval($d["match_id"]);
    $club_id = intval($d["club_id"]);
    $players = $d["players"] ?? [];

    $count = count($players);
    if ($count !== 15) {
        $msg = $count < 15 ? "Phải đăng ký đủ 15 cầu thủ." : "Không được đăng ký quá 15 cầu thủ.";
        echo json_encode(["success" => false, "error" => $msg]);
        exit;
    }

    // Kiểm tra đã có đăng ký chưa
    $reg = $conn->query("SELECT id FROM registrations WHERE match_id=$match_id AND club_id=$club_id")->fetch_row();
    if ($reg) {
        $reg_id = intval($reg[0]);

        // Xóa danh sách cũ
        $conn->query("DELETE FROM registration_details WHERE registration_id = $reg_id");

        // Cập nhật lại danh sách mới
        foreach ($players as $p) {
            $pid = intval($p["id"]);
            $role = $conn->real_escape_string($p["role"]);
            $conn->query("INSERT INTO registration_details (registration_id, player_id, role) VALUES ($reg_id, $pid, '$role')");
        }

        echo json_encode(["success" => true, "updated" => true]);
    } else {
        // Tạo mới nếu chưa có
        $conn->query("INSERT INTO registrations (match_id, club_id) VALUES ($match_id, $club_id)");
        $reg_id = $conn->insert_id;

        foreach ($players as $p) {
            $pid = intval($p["id"]);
            $role = $conn->real_escape_string($p["role"]);
            $conn->query("INSERT INTO registration_details (registration_id, player_id, role) VALUES ($reg_id, $pid, '$role')");
        }

        echo json_encode(["success" => true, "created" => true]);
    }

    exit;
}

# Lấy danh sách cầu thủ đã đăng ký cho trận đấu
if ($action === "registration_details") {
    $match_id = intval($_GET["match_id"]);
    $club_id = intval($_GET["club_id"]);

    $sql = "SELECT rd.player_id, rd.role
            FROM registration_details rd
            JOIN registrations r ON rd.registration_id = r.id
            WHERE r.match_id = $match_id AND r.club_id = $club_id";
    $rs = $conn->query($sql);
    echo json_encode(["success" => true, "data" => $rs->fetch_all(MYSQLI_ASSOC)]);
    exit;
}

# 4) KẾT QUẢ TRẬN ĐẤU

if ($action === "match_save") {
    $d = body();
    $mid  = intval($d["match_id"]);
    $hs = intval($d["home_score"]);
    $as = intval($d["away_score"]);
    $events = $d["events"] ?? [];

    $conn->query("DELETE FROM match_results WHERE match_id=$mid");
    $conn->query("INSERT INTO match_results (match_id, home_score, away_score) VALUES ($mid, $hs, $as)");
    $conn->query("DELETE FROM match_events WHERE match_id=$mid");

    foreach ($events as $ev) {
        $type = $conn->real_escape_string($ev["event_type"]);
        $pid = intval($ev["player_id"]);
        $min = intval($ev["minute"]);
        $conn->query("INSERT INTO match_events (match_id,event_type,player_id,minute)
                      VALUES ($mid,'$type',$pid,$min)");
    }

    echo json_encode(["success" => true]);
    exit;
}

# ============================================================
# Mặc định nếu không khớp action
# ============================================================

echo json_encode(["success" => false, "error" => "Invalid action"]);