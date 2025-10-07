<?php
if (!function_exists('uri')) {
    function uri($num)
    {
        $uri = current_url(true);
        return clear($uri->getSegment($num));
    }
}

if (!function_exists('clear')) {
    function clear($str, $type = '0')
    {
        $str = trim($str);
        if ($type == 'email') {
            if (filter_var($str, FILTER_VALIDATE_EMAIL) === false) {
                $str = "";
            }
        } else if ($type == 1 or $type == 'int') {
            $str = intval($str);
        } else if ($type == 2 or $type == 'float') {
            $str = str_replace(",", ".", $str);
            $str = floatval($str);
        } else if ($type == 3 or $type == 'regx') {
            $str = preg_replace("/[^a-zA-ZА-Яа-я0-9.,!\s]/", "", $str);
        } else if ($type == 'alias') {
            $str = preg_replace("/[^a-zA-Z0-9_-\s]/", "", $str);
        } else if ($type == 4 or $type == 'text') {
            $str = str_replace("'", "&#8242;", $str);
            $str = str_replace("\"", "&#34;", $str);
            $str = stripslashes($str);
            $str = htmlspecialchars($str);
        } else {
            $str = strip_tags($str);
            $str = str_replace("\n", " ", $str);
            $str = str_replace("'", "&#8242;", $str);
            $str = str_replace("\"", "&#34;", $str);
            $str = preg_replace('!\s+!', ' ', $str);
            $str = stripslashes($str);
            $str = htmlspecialchars($str);
        }
        return $str;
    }
}

if (!function_exists('dump')) {
    function dump($data, $continue = false)
    {
        highlight_string("<?php \n\n " . var_export($data, true) . " \n\n ?>");

        if (!$continue) die();
        return true;
    }
}

if (!function_exists('base64to')) {
    function base64to($htmlContent): string
    {
        $uploadDir = "editor/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        preg_match_all('/<img src="data:image\/(png|jpeg|jpg);base64,([^"]+)"/', $htmlContent, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $imageType = $match[1]; // Tipul imaginii (png, jpeg, jpg)
            $imageData = base64_decode($match[2]); // Decodare Base64

            // Creare nume unic pentru imagine
            $imageName = uniqid("img_") . "." . $imageType;
            $imagePath = $uploadDir . $imageName;
            file_put_contents($imagePath, $imageData); // Salvare imagine

            // Înlocuiește Base64 cu link-ul real
            $imageUrl = "/$imagePath";
            $htmlContent = str_replace($match[0], '<img src="' . $imageUrl . '"', $htmlContent);
        }

        return $htmlContent;
    }
}

if (!function_exists('get_lang_for_backend')) {
    function get_lang_for_backend($up = false): string
    {
        return ($up) ? 'RO' : 'ro';
    }
}

if (!function_exists('set_lang')) {
    function set_lang(): void
    {
        $languages = get_languages(true);
        $browserLang = isset($_SERVER["HTTP_ACCEPT_LANGUAGE"]) ? substr($_SERVER["HTTP_ACCEPT_LANGUAGE"], 0, 2) : '';

        if (in_array($browserLang, $languages)) {
            $_SESSION['lang'] = $browserLang;
        } else {
            $_SESSION['lang'] = 'ro';
        }
    }
}

if (!function_exists('get_lang')) {
    function get_lang($up = FALSE): string
    {
        return ($up) ? strtoupper($_SESSION['lang']) : strtolower($_SESSION['lang']);
    }
}

if(!function_exists('get_languages')) {
    function get_languages($param=false): array
    {
        if($param){
            $keys = array();
            foreach(LANGUAGES as $key => $name){
                $keys[] = $key;
            }
            return $keys;
        } else {
            return LANGUAGES;
        }
    }
}

if (!function_exists('cpu')) {
    function cpu($str): array|string|null
    {
        $tr = array(
            "А" => "A", "Б" => "B", "В" => "V", "Г" => "G",
            "Д" => "D", "Е" => "E", "Ё" => "E", "Ж" => "J", "З" => "Z", "И" => "I",
            "Й" => "Y", "К" => "K", "Л" => "L", "М" => "M", "Н" => "N", 'â' => 'a', 'Â' => 'A', 'ă' => 'a', 'Ă' => 'A', 'ţ' => 't', 'Ţ' => 'T', 'ş' => 's', 'Ş' => 'S',
            "О" => "O", "П" => "P", "Р" => "R", "С" => "S", "Т" => "T",
            "У" => "U", "Ф" => "F", "Х" => "H", "Ц" => "TS", "Ч" => "CH", "î" => "i", "Î" => "I", "ț" => "t", "Ț" => "T", "ș" => "s", "Ș" => "S",
            "Ш" => "SH", "Щ" => "SCH", "Ъ" => "", "Ы" => "YI", "Ь" => "",
            "Э" => "E", "Ю" => "YU", "Я" => "YA", "а" => "a", "б" => "b",
            "в" => "v", "г" => "g", "д" => "d", "е" => "e", "ё" => "e", "ж" => "j",
            "з" => "z", "и" => "i", "й" => "y", "к" => "k", "л" => "l",
            "м" => "m", "н" => "n", "о" => "o", "п" => "p", "р" => "r",
            "с" => "s", "т" => "t", "у" => "u", "ф" => "f", "х" => "h",
            "ц" => "ts", "ч" => "ch", "ш" => "sh", "щ" => "sch", "ъ" => "y",
            "ы" => "yi", "ь" => "", "э" => "e", "ю" => "yu", "я" => "ya",
            " " => "-", "(" => "", ")" => "", "*" => "-", "°" => "_grade",
            "." => "", "!" => "", "\\" => "", "/" => "-", "'" => "", "»" => "", "«" => "", "&quot;" => "-", "\"" => "", "&" => "i", "%" => "",
            "$" => 'usd', "€" => 'eur', '#' => '', '<' => '', '>' => '', '+' => '-plus-',
        );
        $str = trim($str);
        $str = strtolower(strtr($str, $tr));
        $str = str_replace(' ', '-', $str);
        $str = preg_replace('/[^A-Za-z0-9\-]/', '', $str);
        $str = preg_replace('/-+/', '-', $str);
        $last = substr($str, -1);
        if ($last == '-') $str = substr($str, 0, -1);

        return $str;
    }
}

if (!function_exists('getRealIpAddr')) {
    function getRealIpAddr()
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP']))
        {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }
}

if (!function_exists('verify_img_extension')) {
    function verify_img_extension($ext): bool
    {
        $file_types = array('jpg', 'jpeg', 'gif', 'png', 'svg');
        if (in_array(strtolower($ext), $file_types)) {return true;} else {return false;}
    }
}

if (!function_exists('createPath')) {
    function createPath($path) {

        if (is_dir(FCPATH . $path)) return $path;

        $items = explode("/", $path);
        $dir = "";


        foreach($items as $item) {
            $dir .= "/" . $item;

            if (!is_dir(FCPATH . '/' . $dir)) mkdir(FCPATH . $dir);
        }

        return $dir;
    }
}

if(!function_exists('unlink_files')) {
    function unlink_files($dir, $file): void
    {
        $main = "uploads" . '/' . $dir . '/' . $file;
        if(is_file($main)) unlink($main);
    }
}

if (!function_exists('backend_categories_tree')) {
    function backend_categories_tree($objects, $edit_path, $delete_path, $parent_id = 0): void
    {
        foreach ($objects as $item) {
            if ($item['parentID'] == $parent_id) {
                $cmod = (!empty($item['isShown'])) ? 'checked' : '';
                $self_class = 'treegrid-' . $item['id'];
                $parent_class = ($parent_id != 0) ? 'treegrid-parent-' . $parent_id : '';
                echo '
                    <tr class="' . $self_class . ' ' . $parent_class . '" style="height: 51px;">
                    
                        <td class="align-middle td-flex">
                            <input type="text" onkeyup="this.value=this.value.replace(/[^\d]/,\'\')" min="1"
                                   class="form-control text-center order" value="'.$item['order'].'"
                                   name="so['.$item['id'].']">
                        </td>

                        <td class="align-middle">'.$item["title".get_lang_for_backend(true)].'</td>
                        
                        <td class="align-middle">
                            <div class="form-check">
                                <label>
                                    <input
                                        data-id="'.$item['id'].'" data-col="isShown" data-table="categories"
                                        '. $cmod .'
                                        class="form-check-input mine_change_check"
                                        type="checkbox">
                                </label>
                            </div>
                        </td>
                        
                        <td class="align-middle">
                            <a href="'.base_url( $edit_path . $item['id']).'" class="btn btn-info">
                                <i class="align-middle" data-feather="edit-2"></i>
                            </a>
                            <a onclick="return confirm('.lang('App.Sure').')"
                                href="'.base_url( $delete_path . $item['id']).'"
                                class="btn btn-danger ">
                                <i class="align-middle" data-feather="trash-2"></i>
                            </a>
                        </td>
                    </tr>';
                backend_categories_tree($objects, $edit_path, $delete_path, $item['id']);
            }
        }
    }
}

if (!function_exists('getIndexedResultArray')) {
    function getIndexedResultArray($builder, string $keyField): array
    {
        $result = $builder->get()->getResultArray();
        return array_column($result, null, $keyField);
    }
}

if (!function_exists('transformFormArrayToRows')) {
    function transformFormArrayToRows($rows, $editor = [], $uri = false): array
    {
        if(empty($rows) || !is_array($rows)) return [];

        foreach ($rows as &$row) {
            foreach($row as $field => $value) {
                $row[$field] = (in_array($field, $editor)) ? base64to($value) : $value;
            }
            if($uri) $row['uri'] = cpu($row['title']);
        }

        $finalRows = [];
        foreach ($rows as $locale => $fields) {
            $finalRows[] = array_merge(['locale' => $locale], $fields);
        }

        return $finalRows;
    }
}

