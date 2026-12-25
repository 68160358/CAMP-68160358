<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop #HTML - FORM</title>
    <link rel="stylesheet" href="{{ asset('asset/mystyle.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>

    <div class="form-card">
        <h1>Workshop #HTML - FORM</h1>

        <form>
            <table>
                <tr>
                    <td class="col"><label for="fname">ชื่อ</label></td>
                    <td><input type="text" id="fname" name="fname"></td>
                </tr>
                <tr>
                    <td class="col"><label for="lname">สกุล</label></td>
                    <td><input type="text" id="lname" name="lname"></td>
                </tr>
                <tr>
                    <td class="col"><label for="birthday">วัน/เดือน/ปีเกิด</label></td>
                    <td><input type="date" id="birthday" name="birthday"></td>
                </tr>
                <tr>
                    <td class="col"><label for="age">อายุ</label></td>
                    <td><input type="text" id="age" name="age"></td>
                </tr>
                <tr>
                    <td class="col"><label>เพศ</label></td>
                    <td class="choice-group">
                        <input type="radio" id="male" name="gender" value="male">
                        <label for="male">ชาย</label>

                        <input type="radio" id="female" name="gender" value="female">
                        <label for="female">หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td class="col"><label for="photo">รูป</label></td>
                    <td><input type="file" id="photo" name="photo"></td>
                </tr>
                <tr>
                    <td class="col"><label for="address">ที่อยู่</label></td>
                    <td>
                        <textarea id="address" name="address" rows="4"></textarea>
                    </td>
                </tr>
                <tr>
                    <td class="col"><label for="favcolor">สีที่ชอบ</label></td>
                    <td>
                        <select id="favcolor" name="favcolor">
                            <option value="สีแดง">สีแดง</option>
                            <option value="สีเขียว">สีเขียว</option>
                            <option value="สีน้ำเงิน">สีน้ำเงิน</option>
                            <option value="สีเหลือง">สีเหลือง</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="col"><label>แนวเพลงที่ชอบ</label></td>
                    <td class="choice-group">
                        <input type="radio" id="music1" name="music" value="เพื่อชีวิต">
                        <label for="music1">เพื่อชีวิต</label>

                        <input type="radio" id="music2" name="music" value="ลูกทุ่ง">
                        <label for="music2">ลูกทุ่ง</label>

                        <input type="radio" id="music3" name="music" value="อื่นๆ">
                        <label for="music3">อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="consent-row">
                        <input type="checkbox" id="consent" name="consent" value="yes">
                        <label for="consent">ยินยอมให้เก็บข้อมูล</label>
                    </td>
                </tr>
                <tr>
                    <td class="btn-row">
                        <input type="reset" value="Reset" class="btn-reset">
                    </td>
                    <td class="btn-row btn-right">
                        <input type="submit" value="Submit" class="btn-submit">
                    </td>
                </tr>
            </table>
        </form>
    </div>

</body>

</html>
