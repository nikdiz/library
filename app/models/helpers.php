<?
function dump($data): void
{
    echo "<pre>";
    var_dump(value: $data);
    echo "</pre>";
}

function dd($data)
{
    dump($data);
    die;
}

function abort($code = "404")
{
    $title = $code;
    $header = "$code - ";
    switch ($code) {
        case "404":
            $header .= "Page not found";
            break;
        case "500":
            $header .= "Server error";
        default:
            break;
    }

    require_once VIEWS . "/error.tmpl.php";
}


function get_request_data(array $fillable, string $get_data = "POST"): array
{
    $data = [];

    if ($get_data == "POST") {
        foreach ($_POST as $key => $value) {
            if (in_array($key, $fillable)) {
                $data[$key] = prep($value);
            }
        }
    }
    return $data;
}

function redirect($url = "")
{
    if ($url) {
        $redirect = $url;
    } else {
        $redirect = PATH;
    }
    header("Location: $redirect");
    die;
}

function prep($data)
{
    return htmlentities(trim($data), ENT_QUOTES);
}

function len(string $str)
{
    return mb_strlen($str, "UTF-8");
}

function old($fieldname)
{
    return isset($_POST[$fieldname]) ?
        prep($_POST[$fieldname]) : "";
}
?>