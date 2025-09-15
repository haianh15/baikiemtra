<!DOCTYPE html>
<html>
    <head>
        <title>Giải phương trình bậc hai</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <?php 
            // Function giải phương trình bậc 2
            function giaiPTB2($a, $b, $c) {
                if ($a == 0) {
                    if ($b == 0) {
                        return ($c == 0) ? "Phương trình vô số nghiệm" : "Phương trình vô nghiệm";
                    } else {
                        return "Phương trình bậc nhất, nghiệm x = " . (-$c / $b);
                    }
                }

                $delta = ($b * $b) - (4 * $a * $c);

                if ($delta < 0) {
                    return "Phương trình vô nghiệm";
                } elseif ($delta == 0) {
                    $x = -$b / (2 * $a);
                    return "Phương trình có nghiệm kép: x1 = x2 = $x";
                } else {
                    $x1 = (-$b + sqrt($delta)) / (2 * $a);
                    $x2 = (-$b - sqrt($delta)) / (2 * $a);
                    return "Phương trình có hai nghiệm phân biệt: x1 = $x1, x2 = $x2";
                }
            }

            $result = '';
            if (isset($_POST['calculate'])) {
                $a = isset($_POST['a']) ? (float)$_POST['a'] : 0;
                $b = isset($_POST['b']) ? (float)$_POST['b'] : 0;
                $c = isset($_POST['c']) ? (float)$_POST['c'] : 0;

                // Gọi function
                $result = giaiPTB2($a, $b, $c);
            }
        ?>
        <h1>Giải phương trình bậc hai</h1>
        <form method="post" action="">
            <input type="text" style="width: 40px" name="a" value=""/>x<sup>2</sup>
            +
            <input type="text" style="width: 40px" name="b" value=""/>x
            + 
            <input type="text" style="width: 40px" name="c" value=""/>
            = 0
            <br/><br/>
            <input type="submit" name="calculate" value="Tính" />
        </form>
        <p><b>Kết quả:</b> <?php echo $result; ?></p>
    </body>
</html>
