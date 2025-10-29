<!--DeJanae Faison CSD 440 -->
<!--M2: HTML PHP Table Assignment due 11/2/25 -->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>=| DeJa Table |=</title>

    </head>
    <body>
        <h1>Random Number Table</h1>
        <table>
            <thead>
                <tr>
                    <!--Table Header spanning 5 columns-->
                    <td colspan="5"> Numbers 1 - 20 </td>
                </tr>
            </thead>
            <tbody>
                <?php
                    //Variable for number of rows and columns
                    $row = 10;
                    $col = 5;
                    //Iterate through rows
                    for ($i=0; $i < $row;$i++):
                ?>
                <tr>
                    <!--Iterate through columns-->
                    <?php for ($j=1; $j <= $col; $j++): ?>
                        <td>
                            <?php echo rand(1, 20);//Print random number in table cell ?>
                        </td>
                    <!--End column iteration-->
                    <?php endfor; ?>
                </tr>

                <!--End row iteration-->
                <?php endfor; ?>
            </tbody>
        </table>

        <!--CSS Styling-->
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
                background-color: #f4f4f4;
                text-align: center;
            }
            h1 {
                color: #3c004bff;
                text-decoration: double underline 2px #3d0166ff;
            }

            table {
                width: 50%;
                margin: 0 auto;
                border-collapse: collapse;
                border: #333 1px solid;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.34);
            }
            thead{
                font-weight: bold;
                color: #1c002cff;
            }

            td {
                border: 1px solid #0f2f6bff;
                padding: 10px;
                text-align: center;
                font-size: 18px;
            }

            tr:nth-child(odd) {
                background-color: #98b1f5ff;
            }

            tr:nth-child(even) {
                background-color: #d8c3f9ff;
            }
        </style>
    </body>
</html>