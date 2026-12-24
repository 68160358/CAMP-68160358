<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop #HTML - FORM</title>
    <link rel="stylesheet" href="{{ asset('asset/mystyle.css') }}">
</head>
<body>
    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 95vh;">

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
                    <td class="col">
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
                    <td><textarea id="address" name="address" rows="4" cols="30"></textarea></td>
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
                    <td class="col">
                        <input type="radio" id="music1" name="music" value="เพื่อชีวิต">
                        <label for="music1">เพื่อชีวิต</label>

                        <input type="radio" id="music2" name="music" value="ลูกทุ่ง">
                        <label for="music2">ลูกทุ่ง</label>

                        <input type="radio" id="music3" name="music" value="อื่นๆ">
                        <label for="music3">อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="col">
                        <br>
                        <input type="checkbox" id="consent" name="consent" value="yes">
                        <label for="consent">ยินยอมให้เก็บข้อมูล</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        <br>
                        <input type="reset" value="Reset">
                    </td>
                    <td style="text-align: right;">
                        <br>
                        <input type="submit" value="Submit">
                    </td>
                </tr>
            </table>
        </form>

    </div>
</body>
</html>
