<?php
$result=0;

$num1=$_POST['num1'];
$num2=$_POST['num2'];
$operation=$_POST['operation'];

switch($operation){
    case 'tambah':
        $result=$num1+$num2;
        break;
    case 'kurang':
        $result=$num1-$num2;
        break;
    case 'kali':
        $result=$num1*$num2;
        break;
    case 'bagi':
        $result=$num1/$num2;
        break;
    default:
        $result="operasi tidak valid";
        break;
}


?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <h1 class="text-center mt-3">Simple Calculator</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
            <div class="mb-3">
                <label for="num1" class="form-label">Bilangan 1</label>
                <input type="number" class="form-control" id="num1" name="num1">
            </div>
             <div class="mb-3">
                <label for="num2" class="form-label">Bilangan 2</label>
                <input type="number" class="form-control" id="num2" name="num2">
            </div>
             <div class="mb-3">
                <label for="operation" class="form-label">Operasi</label>
                <select class="form-select" id="operation" name="operation">
                    <option value="">Pilih Operasi</option>
                    <option value="tambah">Pertambahan</option>
                    <option value="kurang">Pengurangan</option>
                    <option value="kali">Perkalian</option> 
                    <option value="bagi">Pembagian</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Hitung</button>
        </form>
        <h2 class="mt-4">Hasil: <?= $result ?></h2>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>
