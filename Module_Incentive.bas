' ================================================================================
' MODUL: Incentive Processing - CPN.MapDashboard
' DESKRIPSI: Macro untuk pemrosesan data checkout dan rules insentif
'
' RULES INSSENTIF:
' - Non-FDR: Insentif November untuk pekerjaan Oktober -> data SADIX Agustus (3 bulan belakang)
' - FDR: Insentif November untuk pekerjaan Oktober -> data SADIX September (2 bulan belakang)
' ================================================================================

Option Explicit

Private Const MONTH_OFFSET_NON_FDR As Integer = 3
Private Const MONTH_OFFSET_FDR As Integer = 2

Public Sub ProsesInsentifCheckout()
    Dim wb As Workbook
    Dim wsRaw As Worksheet
    Dim wsPivot As Worksheet
    Dim wsCheckout16 As Worksheet
    Dim wsNotVisit As Worksheet
    Dim wsDurasi8 As Worksheet
    Dim wsIzin As Worksheet
    Dim strFilePath As String
    Dim blnIsFDR As Boolean
    Dim intTargetMonth As Integer
    Dim intTargetYear As Integer
    Dim intSadixMonth As Integer
    Dim intSadixYear As Integer

    On Error GoTo ErrorHandler
    Application.ScreenUpdating = False
    Application.DisplayAlerts = False
    Application.Calculation = xlCalculationManual

    Set wb = ThisWorkbook

    blnIsFDR = AskFDRType()

    intTargetMonth = 10
    intTargetYear = Year(Date)

    If blnIsFDR Then
        intSadixMonth = intTargetMonth - MONTH_OFFSET_FDR
        intSadixYear = intTargetYear
        If intSadixMonth <= 0 Then
            intSadixMonth = intSadixMonth + 12
            intSadixYear = intSadixYear - 1
        End If
    Else
        intSadixMonth = intTargetMonth - MONTH_OFFSET_NON_FDR
        intSadixYear = intTargetYear
        If intSadixMonth <= 0 Then
            intSadixMonth = intSadixMonth + 12
            intSadixYear = intSadixYear - 1
        End If
    End If

    MsgBox "Mode: " & IIf(blnIsFDR, "FDR", "Non-FDR") & vbCrLf & _
           "Pekerjaan bulan: " & MonthName(intTargetMonth) & " " & intTargetYear & vbCrLf & _
           "Data SADIX yang digunakan: " & MonthName(intSadixMonth) & " " & intSadixYear, _
           vbInformation, "Konfigurasi Insentif"

    strFilePath = GetRawFilePath()
    If strFilePath = "" Then
        MsgBox "File data mentah tidak dipilih. Proses dibatalkan.", vbExclamation
        GoTo CleanExit
    End If

    Set wsRaw = PrepareRawData(strFilePath)
    If wsRaw Is Nothing Then
        MsgBox "Gagal mempersiapkan data mentah.", vbCritical
        GoTo CleanExit
    End If

    Call AddCheckoutCalculatedColumn(wsRaw)
    Set wsPivot = CreateCheckoutPivot(wsRaw)
    Call FormatLongDate(wsPivot)
    Set wsCheckout16 = CreateSheetCheckoutBelow16(wsPivot)
    Set wsNotVisit = CreateSheetNotVisit(wsPivot)
    Set wsDurasi8 = CreateSheetDurasiBelow8(wsPivot)
    Set wsIzin = CreateSheetIzin(wsPivot)
    Call CopyRemainingSheets(wsPivot, wb)
    Call ProcessSalesNotesAndAbsen(wb)

CleanExit:
    Application.ScreenUpdating = True
    Application.DisplayAlerts = True
    Application.Calculation = xlCalculationAutomatic
    MsgBox "Proses insentif selesai!", vbInformation, "Selesai"
    Exit Sub

ErrorHandler:
    MsgBox "Error: " & Err.Number & " - " & Err.Description, vbCritical
    Resume CleanExit
End Sub

Private Function AskFDRType() As Boolean
    Dim resp As VbMsgBoxResult
    resp = MsgBox("Apakah ini tipe FDR?" & vbCrLf & _
                  "Klik Yes untuk FDR" & vbCrLf & _
                  "Klik No untuk Non-FDR", _
                  vbYesNo + vbQuestion, "Tipe Insentif")
    If resp = vbYes Then
        AskFDRType = True
    Else
        AskFDRType = False
    End If
End Function

Private Function GetRawFilePath() As String
    Dim fd As FileDialog
    Set fd = Application.FileDialog(msoFileDialogFilePicker)
    With fd
        .Title = "Pilih file CPN.MapDashboard (data mentah)"
        .Filters.Add "Excel Files", "*.xls; *.xlsx; *.xlsm", 1
        .Filters.Add "All Files", "*.*", 2
        .FilterIndex = 1
        .AllowMultiSelect = False
        If .Show = -1 Then
            GetRawFilePath = .SelectedItems(1)
        End If
    End With
End Function

Private Function PrepareRawData(ByVal filePath As String) As Worksheet
    Dim wbSource As Workbook
    Dim wsSource As Worksheet
    Dim wsDest As Worksheet
    Dim lastRow As Long, lastCol As Long

    On Error Resume Next
    Set wbSource = Workbooks.Open(filePath, ReadOnly:=True)
    On Error GoTo 0

    If wbSource Is Nothing Then
        Set PrepareRawData = Nothing
        Exit Function
    End If

    Set wsSource = Nothing
    For Each wsSource In wbSource.Worksheets
        If LCase(wsSource.Name) Like "*checkout*" Or LCase(wsSource.Name) Like "*map*" Then
            Exit For
        End If
    Next wsSource

    If wsSource Is Nothing Then Set wsSource = wbSource.Worksheets(1)

    Set wsDest = ThisWorkbook.Worksheets.Add(After:=ThisWorkbook.Worksheets(ThisWorkbook.Worksheets.Count))
    wsDest.Name = "Raw_Checkout"

    lastRow = wsSource.Cells(wsSource.Rows.Count, 1).End(xlUp).Row
    lastCol = wsSource.Cells(1, wsSource.Columns.Count).End(xlToLeft).Column

    wsSource.Range(wsSource.Cells(1, 1), wsSource.Cells(lastRow, lastCol)).Copy _
        Destination:=wsDest.Range("A1")

    wbSource.Close SaveChanges:=False
    Set PrepareRawData = wsDest
End Function

Private Sub AddCheckoutCalculatedColumn(ByVal ws As Worksheet)
    Dim lastRow As Long, lastCol As Long
    Dim checkoutCol As Long
    Dim newCol As Long
    Dim c As Range
    Dim i As Long

    lastRow = ws.Cells(ws.Rows.Count, 1).End(xlUp).Row
    lastCol = ws.Cells(1, ws.Columns.Count).End(xlToLeft).Column

    checkoutCol = 0
    For Each c In ws.Range(ws.Cells(1, 1), ws.Cells(1, lastCol))
        If LCase(Trim(c.Value)) = "checkout" Then
            checkoutCol = c.Column
            Exit For
        End If
    Next c

    If checkoutCol = 0 Then
        MsgBox "Kolom 'checkout' tidak ditemukan pada sheet data mentah.", vbExclamation
        Exit Sub
    End If

    newCol = checkoutCol + 1
    ws.Cells(1, newCol).Value = "Checkout_Calc"

    For i = 2 To lastRow
        ws.Cells(i, newCol).Formula = "=" & ws.Cells(i, checkoutCol).Address & "*1"
    Next i
End Sub

Private Function CreateCheckoutPivot(ByVal wsRaw As Worksheet) As Worksheet
    Dim wb As Workbook
    Dim wsPivot As Worksheet
    Dim pc As PivotCache
    Dim pt As PivotTable
    Dim lastRow As Long, lastCol As Long
    Dim rngData As Range

    Set wb = ThisWorkbook

    lastRow = wsRaw.Cells(wsRaw.Rows.Count, 1).End(xlUp).Row
    lastCol = wsRaw.Cells(1, wsRaw.Columns.Count).End(xlToLeft).Column
    Set rngData = wsRaw.Range(wsRaw.Cells(1, 1), wsRaw.Cells(lastRow, lastCol))

    Set wsPivot = wb.Worksheets.Add(After:=wb.Worksheets(wb.Worksheets.Count))
    wsPivot.Name = "Pivot_Checkout"

    Set pc = wb.PivotCaches.Create( _
        SourceType:=xlDatabase, _
        SourceData:=rngData)

    Set pt = pc.CreatePivotTable( _
        TableDestination:=wsPivot.Range("A3"), _
        TableName:="PvtCheckout")

    With pt
        .PivotFields("Calls Status").Orientation = xlPageField
        .PivotFields("Calls Status").Position = 1

        .PivotFields("Salesman").Orientation = xlRowField
        .PivotFields("Salesman").Position = 1
        .PivotFields("Date").Orientation = xlRowField
        .PivotFields("Date").Position = 2

        .AddDataField .PivotFields("Jam Checkout"), "Max of Jam Checkout", xlMax
    End With

    pt.ColumnGrand = False
    pt.RowGrand = False

    Set CreateCheckoutPivot = wsPivot
End Function

Private Sub FormatLongDate(ByVal ws As Worksheet)
    Dim lastRow As Long
    Dim r As Range
    Dim dateCol As Long
    Dim c As Range

    lastRow = ws.Cells(ws.Rows.Count, 1).End(xlUp).Row

    dateCol = 0
    For Each c In ws.Range(ws.Cells(1, 1), ws.Cells(1, ws.Columns.Count))
        If LCase(Trim(c.Value)) = "date" Then
            dateCol = c.Column
            Exit For
        End If
    Next c

    If dateCol > 0 Then
        Set r = ws.Range(ws.Cells(2, dateCol), ws.Cells(lastRow, dateCol))
        r.NumberFormat = "dddd, dd mmmm yyyy"
    End If
End Sub

Private Function CreateSheetCheckoutBelow16(ByVal wsPivot As Worksheet) As Worksheet
    Dim wb As Workbook
    Dim wsNew As Worksheet
    Dim lastRow As Long, lastCol As Long
    Dim i As Long
    Dim checkoutTime As Date
    Dim newRow As Long
    Dim checkoutCol As Long
    Dim spvCol As Long

    Set wb = ThisWorkbook
    Set wsNew = wb.Worksheets.Add(After:=wb.Worksheets(wb.Worksheets.Count))
    wsNew.Name = "CHECK OUT DIBAWAH 16:00"

    lastRow = wsPivot.Cells(wsPivot.Rows.Count, 1).End(xlUp).Row
    lastCol = wsPivot.Cells(1, wsPivot.Columns.Count).End(xlToLeft).Column

    wsPivot.Range(wsPivot.Cells(1, 1), wsPivot.Cells(1, lastCol)).Copy _
        Destination:=wsNew.Range("A1")

    newRow = 2

    For i = 2 To lastRow
        checkoutCol = FindColumnByHeader(wsPivot, "Jam Checkout")

        If checkoutCol > 0 Then
            checkoutTime = wsPivot.Cells(i, checkoutCol).Value

            If checkoutTime < TimeValue("16:00:00") Then
                If Weekday(wsPivot.Cells(i, FindColumnByHeader(wsPivot, "Date")).Value, vbMonday) <> 6 Then
                    wsPivot.Rows(i).Copy Destination:=wsNew.Rows(newRow)

                    spvCol = FindColumnByHeader(wsPivot, "SPV")
                    If spvCol > 0 And wsNew.Cells(newRow, spvCol).Value <> "" Then
                        wsNew.Cells(newRow, lastCol + 1).Value = "Keterangan SPV: " & wsNew.Cells(newRow, spvCol).Value
                    End If

                    newRow = newRow + 1
                End If
            End If
        End If
    Next i

    wsNew.Columns.AutoFit
    Set CreateSheetCheckoutBelow16 = wsNew
End Function

Private Function CreateSheetNotVisit(ByVal wsPivot As Worksheet) As Worksheet
    Dim wb As Workbook
    Dim wsNew As Worksheet
    Dim lastRow As Long, lastCol As Long
    Dim i As Long, newRow As Long
    Dim statusCol As Long

    Set wb = ThisWorkbook
    Set wsNew = wb.Worksheets.Add(After:=wb.Worksheets(wb.Worksheets.Count))
    wsNew.Name = "Not_Visit"

    lastRow = wsPivot.Cells(wsPivot.Rows.Count, 1).End(xlUp).Row
    lastCol = wsPivot.Cells(1, wsPivot.Columns.Count).End(xlToLeft).Column

    wsPivot.Range(wsPivot.Cells(1, 1), wsPivot.Cells(1, lastCol)).Copy _
        Destination:=wsNew.Range("A1")

    newRow = 2
    statusCol = FindColumnByHeader(wsPivot, "Calls Status")

    If statusCol = 0 Then statusCol = FindColumnByHeader(wsPivot, "Status")

    For i = 2 To lastRow
        If statusCol > 0 Then
            If LCase(Trim(wsPivot.Cells(i, statusCol).Value)) = "not visit" Then
                wsPivot.Rows(i).Copy Destination:=wsNew.Rows(newRow)
                newRow = newRow + 1
            End If
        End If
    Next i

    wsNew.Columns.AutoFit
    Set CreateSheetNotVisit = wsNew
End Function

Private Function CreateSheetDurasiBelow8(ByVal wsPivot As Worksheet) As Worksheet
    Dim wb As Workbook
    Dim wsNew As Worksheet
    Dim lastRow As Long, lastCol As Long
    Dim i As Long, newRow As Long
    Dim durasiCol As Long
    Dim durasiVal As Double

    Set wb = ThisWorkbook
    Set wsNew = wb.Worksheets.Add(After:=wb.Worksheets(wb.Worksheets.Count))
    wsNew.Name = "Durasi_Bawah_8Menit"

    lastRow = wsPivot.Cells(wsPivot.Rows.Count, 1).End(xlUp).Row
    lastCol = wsPivot.Cells(1, wsPivot.Columns.Count).End(xlToLeft).Column

    wsPivot.Range(wsPivot.Cells(1, 1), wsPivot.Cells(1, lastCol)).Copy _
        Destination:=wsNew.Range("A1")

    newRow = 2
    durasiCol = FindColumnByHeader(wsPivot, "Durasi")

    If durasiCol = 0 Then durasiCol = FindColumnByHeader(wsPivot, "Duration")

    For i = 2 To lastRow
        If durasiCol > 0 Then
            durasiVal = wsPivot.Cells(i, durasiCol).Value

            If durasiVal < (8 / 1440) Then
                wsPivot.Rows(i).Copy Destination:=wsNew.Rows(newRow)
                newRow = newRow + 1
            End If
        End If
    Next i

    wsNew.Columns.AutoFit
    Set CreateSheetDurasiBelow8 = wsNew
End Function

Private Function CreateSheetIzin(ByVal wsPivot As Worksheet) As Worksheet
    Dim wb As Workbook
    Dim wsNew As Worksheet
    Dim lastRow As Long, lastCol As Long
    Dim i As Long, newRow As Long
    Dim statusCol As Long

    Set wb = ThisWorkbook
    Set wsNew = wb.Worksheets.Add(After:=wb.Worksheets(wb.Worksheets.Count))
    wsNew.Name = "Izin"

    lastRow = wsPivot.Cells(wsPivot.Rows.Count, 1).End(xlUp).Row
    lastCol = wsPivot.Cells(1, wsPivot.Columns.Count).End(xlToLeft).Column

    wsPivot.Range(wsPivot.Cells(1, 1), wsPivot.Cells(1, lastCol)).Copy _
        Destination:=wsNew.Range("A1")

    newRow = 2
    statusCol = FindColumnByHeader(wsPivot, "Calls Status")

    If statusCol = 0 Then statusCol = FindColumnByHeader(wsPivot, "Status")

    For i = 2 To lastRow
        If statusCol > 0 Then
            If LCase(Trim(wsPivot.Cells(i, statusCol).Value)) = "izin" Then
                wsPivot.Rows(i).Copy Destination:=wsNew.Rows(newRow)
                newRow = newRow + 1
            End If
        End If
    Next i

    wsNew.Columns.AutoFit
    Set CreateSheetIzin = wsNew
End Function

Private Sub CopyRemainingSheets(ByVal wsPivot As Worksheet, ByVal wb As Workbook)
    Dim wsSisa As Worksheet
    Dim lastRow As Long, lastCol As Long

    Set wsSisa = wb.Worksheets.Add(After:=wb.Worksheets(wb.Worksheets.Count))
    wsSisa.Name = "Sisa_Data"

    lastRow = wsPivot.Cells(wsPivot.Rows.Count, 1).End(xlUp).Row
    lastCol = wsPivot.Cells(1, wsPivot.Columns.Count).End(xlToLeft).Column

    wsPivot.Range(wsPivot.Cells(1, 1), wsPivot.Cells(lastRow, lastCol)).Copy _
        Destination:=wsSisa.Range("A1")

    wsSisa.Columns.AutoFit
End Sub

Private Sub ProcessSalesNotesAndAbsen(ByVal wb As Workbook)
    Dim fd As FileDialog
    Dim strPath As String

    Set fd = Application.FileDialog(msoFileDialogFilePicker)
    With fd
        .Title = "Pilih file Sales Notes"
        .Filters.Add "Excel Files", "*.xls; *.xlsx; *.xlsm", 1
        .AllowMultiSelect = False
        If .Show = -1 Then
            strPath = .SelectedItems(1)
            Call ImportSalesNotes(strPath, wb)
        End If
    End With

    Set fd = Application.FileDialog(msoFileDialogFilePicker)
    With fd
        .Title = "Pilih file Absen"
        .Filters.Add "Excel Files", "*.xls; *.xlsx; *.xlsm", 1
        .AllowMultiSelect = False
        If .Show = -1 Then
            strPath = .SelectedItems(1)
            Call ImportAbsen(strPath, wb)
        End If
    End With
End Sub

Private Sub ImportSalesNotes(ByVal filePath As String, ByVal wb As Workbook)
    Dim wbSrc As Workbook
    Dim wsSrc As Worksheet
    Dim wsDest As Worksheet
    Dim lastRow As Long, lastCol As Long

    On Error Resume Next
    Set wbSrc = Workbooks.Open(filePath, ReadOnly:=True)
    On Error GoTo 0

    If wbSrc Is Nothing Then Exit Sub

    Set wsSrc = wbSrc.Worksheets(1)
    Set wsDest = wb.Worksheets.Add(After:=wb.Worksheets(wb.Worksheets.Count))
    wsDest.Name = "Sales_Notes"

    lastRow = wsSrc.Cells(wsSrc.Rows.Count, 1).End(xlUp).Row
    lastCol = wsSrc.Cells(1, wsSrc.Columns.Count).End(xlToLeft).Column

    wsSrc.Range(wsSrc.Cells(1, 1), wsSrc.Cells(lastRow, lastCol)).Copy _
        Destination:=wsDest.Range("A1")

    wbSrc.Close SaveChanges:=False
    wsDest.Columns.AutoFit
End Sub

Private Sub ImportAbsen(ByVal filePath As String, ByVal wb As Workbook)
    Dim wbSrc As Workbook
    Dim wsSrc As Worksheet
    Dim wsDest As Worksheet
    Dim lastRow As Long, lastCol As Long

    On Error Resume Next
    Set wbSrc = Workbooks.Open(filePath, ReadOnly:=True)
    On Error GoTo 0

    If wbSrc Is Nothing Then Exit Sub

    Set wsSrc = wbSrc.Worksheets(1)
    Set wsDest = wb.Worksheets.Add(After:=wb.Worksheets(wb.Worksheets.Count))
    wsDest.Name = "Absen"

    lastRow = wsSrc.Cells(wsSrc.Rows.Count, 1).End(xlUp).Row
    lastCol = wsSrc.Cells(1, wsSrc.Columns.Count).End(xlToLeft).Column

    wsSrc.Range(wsSrc.Cells(1, 1), wsSrc.Cells(lastRow, lastCol)).Copy _
        Destination:=wsDest.Range("A1")

    wbSrc.Close SaveChanges:=False
    wsDest.Columns.AutoFit
End Sub

Private Function FindColumnByHeader(ByVal ws As Worksheet, ByVal headerName As String) As Long
    Dim lastCol As Long
    Dim c As Range

    lastCol = ws.Cells(1, ws.Columns.Count).End(xlToLeft).Column

    For Each c In ws.Range(ws.Cells(1, 1), ws.Cells(1, lastCol))
        If LCase(Trim(c.Value)) = LCase(Trim(headerName)) Then
            FindColumnByHeader = c.Column
            Exit Function
        End If
    Next c

    FindColumnByHeader = 0
End Function

Public Sub HitungBulanSadix(ByVal intTargetMonth As Integer, ByVal intTargetYear As Integer, _
                            ByVal blnIsFDR As Boolean, _
                            ByRef intSadixMonth As Integer, ByRef intSadixYear As Integer)
    Dim intOffset As Integer

    If blnIsFDR Then
        intOffset = MONTH_OFFSET_FDR
    Else
        intOffset = MONTH_OFFSET_NON_FDR
    End If

    intSadixMonth = intTargetMonth - intOffset
    intSadixYear = intTargetYear

    Do While intSadixMonth <= 0
        intSadixMonth = intSadixMonth + 12
        intSadixYear = intSadixYear - 1
    Loop
End Sub
