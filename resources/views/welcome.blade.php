<!DOCTYPE html>
<html>
    <head>
    <title>Workshop #HTML - FORM</title>
    <link rel="stylesheet" href="../../public/asset/mystyle.css">
    </head>
    <body>
        <h1>Workshop #HTML - FORM</h1>
        <form>
            <table>
                <tr>
                    <td><label for="fname">ชื่อ</label></td>
                    <td><input type="text" id="fname" name="fname"></td>
                </tr>
                <tr>
                    <td><label for="fname">ชื่อ2</label></td>
                    <td><input type="text" id="fname" name="fname"></td>
                </tr>
                <tr>
                    <td><label for="lname">นามสกุล</label></td>
                    <td><input type="text" id="lname" name="lname"></td>
                </tr>
                <tr>
                    <td><label for="birthday">วันเกิด</label></td>
                    <td><input type="date" id="birthday" name="birthday"></td>
                </tr>
                <tr>
                    <td><label for="age">อายุ</label></td>
                    <td><input type="number" id="age" name="age"></td>
                </tr>
                <tr>
                    <td><label>เพศ</label></td>
                    <td>
                        <input type="radio" id="male" name="gender" value="male">
                        <label for="male">ชาย</label>

                        <input type="radio" id="female" name="gender" value="female">
                        <label for="female">หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td><label for="photo">รูป</label></td>
                    <td><input type="file" id="photo" name="photo"></td>
                </tr>
                <tr>
                    <td><label for="address">ที่อยู่</label></td>
                    <td><textarea id="address" name="address" rows="4" cols="30"></textarea></td>
                </tr>
                <tr>
                    <td><label for="favcolor">สีที่ชอบ</label></td>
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
                    <td><label>แนวเพลงที่ชอบ</label></td>
                    <td>
                        <input type="radio" id="music1" name="music" value="เพื่อชีวิต">
                        <label for="music1">เพื่อชีวิต</label>

                        <input type="radio" id="music2" name="music" value="ลูกทุ่ง">
                        <label for="music2">ลูกทุ่ง</label>

                        <input type="radio" id="music3" name="music" value="อื่นๆ">
                        <label for="music3">อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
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
                    <td>
                        <br>
                        <input type="submit" value="Submit">
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>
