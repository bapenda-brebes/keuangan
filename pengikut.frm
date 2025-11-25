VERSION 5.00
Object = "{831FDD16-0C5C-11D2-A9FC-0000F8754DA1}#2.0#0"; "MSCOMCTL.OCX"
Object = "{EAFDAFBF-1D88-41DD-B117-60ECBC4B8441}#1.0#0"; "vkUserControlsXP.ocx"
Object = "{BDF6FCF6-E2A0-4DA6-8DF8-FA27594705C8}#26.1#0"; "xpcontrols.ocx"
Begin VB.Form pengikut 
   BackColor       =   &H00FFFFFF&
   BorderStyle     =   4  'Fixed ToolWindow
   ClientHeight    =   4170
   ClientLeft      =   15
   ClientTop       =   315
   ClientWidth     =   7965
   ControlBox      =   0   'False
   Icon            =   "pengikut.frx":0000
   LinkTopic       =   "Form1"
   MaxButton       =   0   'False
   MinButton       =   0   'False
   ScaleHeight     =   4170
   ScaleWidth      =   7965
   ShowInTaskbar   =   0   'False
   StartUpPosition =   2  'CenterScreen
   Begin VB.TextBox Text17 
      Height          =   375
      Left            =   8520
      TabIndex        =   29
      Top             =   6960
      Width           =   2775
   End
   Begin VB.TextBox Text16 
      Height          =   375
      Left            =   7800
      TabIndex        =   24
      Top             =   6480
      Width           =   2775
   End
   Begin VB.TextBox Text15 
      Height          =   375
      Left            =   5520
      TabIndex        =   23
      Top             =   7320
      Width           =   2775
   End
   Begin VB.TextBox Text14 
      Height          =   375
      Left            =   5640
      TabIndex        =   22
      Top             =   6960
      Width           =   2775
   End
   Begin VB.TextBox Text13 
      Height          =   375
      Left            =   2760
      TabIndex        =   21
      Top             =   7320
      Width           =   2775
   End
   Begin VB.TextBox Text12 
      Height          =   375
      Left            =   2760
      TabIndex        =   20
      Top             =   6960
      Width           =   2775
   End
   Begin VB.TextBox Text11 
      Height          =   375
      Left            =   0
      TabIndex        =   19
      Top             =   7320
      Width           =   2775
   End
   Begin VB.TextBox Text10 
      Height          =   375
      Left            =   0
      TabIndex        =   18
      Top             =   6960
      Width           =   2775
   End
   Begin VB.TextBox Text9 
      Height          =   375
      Left            =   2880
      TabIndex        =   17
      Top             =   6480
      Width           =   2775
   End
   Begin VB.TextBox Text8 
      Height          =   375
      Left            =   1800
      TabIndex        =   16
      Top             =   4800
      Width           =   2775
   End
   Begin VB.PictureBox Picture1 
      Height          =   255
      Left            =   1080
      ScaleHeight     =   195
      ScaleWidth      =   4275
      TabIndex        =   9
      Top             =   3120
      Visible         =   0   'False
      Width           =   4335
   End
   Begin MSComctlLib.ListView lv 
      Height          =   1815
      Left            =   120
      TabIndex        =   12
      Top             =   1920
      Width           =   7695
      _ExtentX        =   13573
      _ExtentY        =   3201
      LabelWrap       =   -1  'True
      HideSelection   =   -1  'True
      _Version        =   393217
      ForeColor       =   -2147483640
      BackColor       =   -2147483643
      BorderStyle     =   1
      Appearance      =   0
      BeginProperty Font {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      NumItems        =   0
   End
   Begin VB.TextBox Text7 
      Height          =   375
      Left            =   1800
      TabIndex        =   11
      Top             =   4320
      Width           =   2535
   End
   Begin VB.TextBox Text6 
      Height          =   375
      Left            =   0
      TabIndex        =   10
      Top             =   6000
      Width           =   1935
   End
   Begin VB.TextBox Text1 
      Height          =   375
      Left            =   6240
      TabIndex        =   3
      Top             =   6000
      Width           =   2775
   End
   Begin Project1.vbButton command4 
      Height          =   360
      Left            =   2160
      TabIndex        =   4
      Top             =   1440
      Width           =   1080
      _ExtentX        =   1905
      _ExtentY        =   635
      BTYPE           =   5
      TX              =   "Simpan"
      ENAB            =   -1  'True
      BeginProperty FONT {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      COLTYPE         =   2
      FOCUSR          =   -1  'True
      BCOL            =   16777215
      BCOLO           =   16777215
      FCOL            =   0
      FCOLO           =   255
      MCOL            =   12632256
      MPTR            =   99
      MICON           =   "pengikut.frx":0A02
      PICN            =   "pengikut.frx":0D1C
      PICH            =   "pengikut.frx":172E
      UMCOL           =   -1  'True
      SOFT            =   0   'False
      PICPOS          =   0
      NGREY           =   0   'False
      FX              =   0
      HAND            =   -1  'True
      CHECK           =   0   'False
      VALUE           =   0   'False
   End
   Begin Project1.vbButton command6 
      Height          =   360
      Left            =   4560
      TabIndex        =   5
      Top             =   1440
      Width           =   1080
      _ExtentX        =   1905
      _ExtentY        =   635
      BTYPE           =   5
      TX              =   "Tutup"
      ENAB            =   -1  'True
      BeginProperty FONT {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      COLTYPE         =   2
      FOCUSR          =   -1  'True
      BCOL            =   16777215
      BCOLO           =   16777215
      FCOL            =   0
      FCOLO           =   255
      MCOL            =   12632256
      MPTR            =   99
      MICON           =   "pengikut.frx":1AA5
      PICN            =   "pengikut.frx":1DBF
      UMCOL           =   -1  'True
      SOFT            =   0   'False
      PICPOS          =   0
      NGREY           =   0   'False
      FX              =   0
      HAND            =   -1  'True
      CHECK           =   0   'False
      VALUE           =   0   'False
   End
   Begin Project1.vbButton command5 
      Height          =   360
      Left            =   3360
      TabIndex        =   6
      Top             =   1440
      Width           =   1080
      _ExtentX        =   1905
      _ExtentY        =   635
      BTYPE           =   5
      TX              =   "Hapus"
      ENAB            =   -1  'True
      BeginProperty FONT {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      COLTYPE         =   2
      FOCUSR          =   -1  'True
      BCOL            =   16777215
      BCOLO           =   16777215
      FCOL            =   0
      FCOLO           =   255
      MCOL            =   12632256
      MPTR            =   99
      MICON           =   "pengikut.frx":2103
      PICN            =   "pengikut.frx":241D
      PICH            =   "pengikut.frx":2E2F
      UMCOL           =   -1  'True
      SOFT            =   0   'False
      PICPOS          =   0
      NGREY           =   0   'False
      FX              =   0
      HAND            =   -1  'True
      CHECK           =   0   'False
      VALUE           =   0   'False
   End
   Begin XPControls.XPText text5 
      Height          =   345
      Left            =   6720
      TabIndex        =   7
      Top             =   1440
      Visible         =   0   'False
      Width           =   1095
      _ExtentX        =   1931
      _ExtentY        =   609
      Text            =   ""
      Alignment       =   2
      ForeColor       =   255
      BeginProperty Font {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "Tahoma"
         Size            =   12
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      Locked          =   -1  'True
      Appearance      =   0
   End
   Begin vkUserContolsXP.vkTextBox text3 
      Height          =   315
      Left            =   2160
      TabIndex        =   25
      Top             =   600
      Width           =   1335
      _ExtentX        =   2355
      _ExtentY        =   556
      BeginProperty LegendFont {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "MS Sans Serif"
         Size            =   8.25
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      BeginProperty Font {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      BorderColor     =   255
      Locked          =   -1  'True
      LegendForeColor =   16750899
   End
   Begin vkUserContolsXP.vkTextBox text4 
      Height          =   315
      Left            =   3960
      TabIndex        =   26
      Top             =   600
      Width           =   1335
      _ExtentX        =   2355
      _ExtentY        =   556
      BeginProperty LegendFont {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "MS Sans Serif"
         Size            =   8.25
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      BeginProperty Font {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      BorderColor     =   255
      Locked          =   -1  'True
      LegendForeColor =   16750899
   End
   Begin vkUserContolsXP.vkTextBox text2 
      Height          =   315
      Left            =   2160
      TabIndex        =   27
      Top             =   960
      Width           =   4935
      _ExtentX        =   8705
      _ExtentY        =   556
      BeginProperty LegendFont {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "MS Sans Serif"
         Size            =   8.25
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      BeginProperty Font {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      BorderColor     =   255
      Locked          =   -1  'True
      LegendForeColor =   16750899
   End
   Begin Project1.vbButton aerobutton4 
      Height          =   330
      Left            =   7200
      TabIndex        =   28
      Top             =   960
      Width           =   375
      _ExtentX        =   661
      _ExtentY        =   582
      BTYPE           =   5
      TX              =   ""
      ENAB            =   -1  'True
      BeginProperty FONT {0BE35203-8F91-11CE-9DE3-00AA004BB851} 
         Name            =   "MS Sans Serif"
         Size            =   8.25
         Charset         =   0
         Weight          =   700
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      COLTYPE         =   1
      FOCUSR          =   -1  'True
      BCOL            =   -2147483645
      BCOLO           =   -2147483645
      FCOL            =   0
      FCOLO           =   0
      MCOL            =   16777215
      MPTR            =   99
      MICON           =   "pengikut.frx":3841
      PICN            =   "pengikut.frx":3B5B
      UMCOL           =   -1  'True
      SOFT            =   0   'False
      PICPOS          =   1
      NGREY           =   0   'False
      FX              =   0
      HAND            =   -1  'True
      CHECK           =   0   'False
      VALUE           =   0   'False
   End
   Begin VB.Label Label4 
      Alignment       =   1  'Right Justify
      BackColor       =   &H00FFFFFF&
      Caption         =   "Tambah Pengikut Bila Belum Ada Namanya"
      BeginProperty Font 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      ForeColor       =   &H00000000&
      Height          =   255
      Left            =   3720
      MouseIcon       =   "pengikut.frx":456D
      MousePointer    =   99  'Custom
      TabIndex        =   15
      Top             =   240
      Width           =   4095
   End
   Begin VB.Label Label3 
      Alignment       =   2  'Center
      BackColor       =   &H00FFFFFF&
      Caption         =   "SD"
      BeginProperty Font 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      ForeColor       =   &H00000000&
      Height          =   255
      Left            =   3480
      TabIndex        =   14
      Top             =   600
      Width           =   495
   End
   Begin VB.Label Label2 
      BackColor       =   &H00FFFFFF&
      Caption         =   "Tanggal Berangkat "
      BeginProperty Font 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      ForeColor       =   &H00000000&
      Height          =   255
      Left            =   360
      TabIndex        =   13
      Top             =   600
      Width           =   1935
   End
   Begin VB.Label Label1 
      Alignment       =   1  'Right Justify
      BackColor       =   &H00FFFFFF&
      Caption         =   "Nama Pengikut :"
      BeginProperty Font 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      ForeColor       =   &H00000000&
      Height          =   255
      Left            =   6840
      TabIndex        =   8
      Top             =   3840
      Width           =   975
   End
   Begin VB.Label Label11 
      BackColor       =   &H00FFFFFF&
      Caption         =   "No Agenda "
      BeginProperty Font 
         Name            =   "Tahoma"
         Size            =   12
         Charset         =   0
         Weight          =   700
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      ForeColor       =   &H00000000&
      Height          =   375
      Left            =   360
      TabIndex        =   2
      Top             =   240
      Width           =   1575
   End
   Begin VB.Label Label8 
      BackColor       =   &H00FFFFFF&
      Caption         =   "Label8"
      BeginProperty Font 
         Name            =   "Tahoma"
         Size            =   12
         Charset         =   0
         Weight          =   700
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      ForeColor       =   &H00000000&
      Height          =   375
      Left            =   2160
      TabIndex        =   1
      Top             =   240
      Width           =   975
   End
   Begin VB.Label Label10 
      BackColor       =   &H00FFFFFF&
      Caption         =   "Nama Pengikut "
      BeginProperty Font 
         Name            =   "Tahoma"
         Size            =   9.75
         Charset         =   0
         Weight          =   400
         Underline       =   0   'False
         Italic          =   0   'False
         Strikethrough   =   0   'False
      EndProperty
      ForeColor       =   &H00000000&
      Height          =   255
      Left            =   360
      TabIndex        =   0
      Top             =   960
      Width           =   1935
   End
   Begin VB.Menu DAFTARRR 
      Caption         =   "DAFTAR PENGIKUT"
   End
End
Attribute VB_Name = "pengikut"
Attribute VB_GlobalNameSpace = False
Attribute VB_Creatable = False
Attribute VB_PredeclaredId = True
Attribute VB_Exposed = False
Dim vartext13 As String
Dim vartext1 As String
Dim vartext6 As String
Private Sub setBackColorListView(ByVal objList As ListView, ByVal objPic As PictureBox)
On Error Resume Next
    Dim i As Long
    objPic.BackColor = objList.BackColor
    objPic.ScaleMode = vbTwips
    objPic.BorderStyle = vbBSNone
    objPic.AutoRedraw = True
    objPic.Width = objList.Width
    objPic.Height = objList.ListItems(1).Height * (objList.ListItems.Count)
    objPic.ScaleHeight = objList.ListItems.Count
    objPic.ScaleWidth = 1
    objPic.DrawWidth = 1
    objPic.Cls
    For i = 1 To objList.ListItems.Count
       If i Mod 2 = 0 Then
         'objPic.Line (0, i - 1)-(1, i), RGB(255, 255, 255), BF 'ganti warnanya caranya ganti angka yang didalam RGB()
         objPic.Line (0, i - 1)-(1, i), RGB(255, 245, 238), BF 'ganti warnanya caranya ganti angka yang didalam RGB()
       Else
         objPic.Line (0, i - 1)-(1, i), RGB(255, 255, 255), BF 'ganti warnanya caranya ganti angka yang didalam RGB()
       End If
    Next
    objList.Picture = objPic.Image
End Sub
Sub SetLV()
With lv
    .View = lvwReport
    .GridLines = True
    .MultiSelect = True
    .FullRowSelect = True
    .ColumnHeaders.Add 1, , "NIP", 2300
    .ColumnHeaders.Add 2, , "Nama PNS", 2500
    .ColumnHeaders.Add 3, , "Tgl Berangkat", 1300, lvwColumnCenter
    .ColumnHeaders.Add 4, , "Tgl Kembali", 1300, lvwColumnCenter
    '.ColumnHeaders.Add 5, , "Anggaran", 1500, lvwColumnRight
    '.ColumnHeaders.Add 6, , "Target", 1500, lvwColumnRight
    '.ColumnHeaders.Add 7, , "Fisik", 700, lvwColumnRight
    '.ColumnHeaders.Add 8, , "Real", 700, lvwColumnRight
    '.ColumnHeaders.Add 9, , "Jenis Kegiatan", 1550
End With
End Sub
Sub SetLV2()
With lv
    .ColumnHeaders.clear
End With
End Sub

Sub TplGrid()
On Error Resume Next
    Dim Lst As ListItem, nmr As Integer
    With StrSql25
    lv.ListItems.clear
    Do While Not StrSql25.EOF
    Set Lst = lv.ListItems.Add
    'nmr = nmr + 1
    Lst.Text = StrSql25!nip
    Lst.SubItems(1) = StrSql25!nama
    Lst.SubItems(2) = StrSql25!tgl_berangkat
    Lst.SubItems(3) = StrSql25!tgl_kembali
    StrSql25.MoveNext
    Loop
    End With
End Sub
Private Sub AeroButton4_Click()
datapns11.text4.Text = pengikut.text3.Text
datapns11.text5.Text = pengikut.text4.Text
datapns11.Text6.Text = pengikut.text5.Text
Text6.Text = ""
Text7.Text = ""
datapns11.Show (1)
End Sub

Private Sub Command4_Click()
On Error Resume Next
    Koneksi18
    sql = " SELECT * FROM tb_bantu1 where nip='" + Trim(Text1.Text) + "' and tahun= '" + Trim(text5.Text) + "'"
    StrSql18.Open sql
    Do While Not StrSql18.EOF
    Text17.Text = StrSql18!tgl_berangkat
            Dim tgl11a As String
            Dim tgl21a As String
            Dim tgl31a As String
            Dim tgl41a As String
            
                varmeb1a = CDate(Text17.Text) '09-02-2015'
                tgl11a = varmeb1a
                tgl11a = Format(varmeb1a, "yyyy-mm-dd")
                
                varmeb21a = CDate(text3.Text) '09-02-2015'
                tgl21a = varmeb21a
                tgl21a = Format(varmeb21a, "yyyy-mm-dd")
                
                varmeb31a = CDate(text4.Text) '09-02-2015'
                tgl31a = varmeb31a
                tgl31a = Format(varmeb31a, "yyyy-mm-dd")
            
            If tgl11a >= tgl21a And tgl11a <= tgl31a Then
                respo = MsgBox("Nama" + " " + UCase(Trim(text2.Text)) + " " + "Pernah Lembur Pada Tanggal" + " " + Text17.Text, vbInformation, "Sim Surat")
                Exit Sub
            End If
        StrSql18.MoveNext
    Loop

If Text1.Text = "" Then
    respo = MsgBox("Anda Belum Memilih Nama Pengikut ...!", vbInformation, "Sim Surat ...")
    Exit Sub
    text2.SetFocus
Else
    Koneksi1
    sql = " SELECT * FROM tb_pengikut_sppd "
    'where tahun='" + Trim(Text5.Text) + "' and no_agenda='" + Trim(Label8.Caption) + "' "
    strsql.Open sql
        strsql.AddNew
            strsql!no_agenda = Trim(Label8.Caption)
            strsql!nip = Trim(Text1.Text)
            strsql!nama = Trim(text2.Text)
            strsql!tgl_berangkat = text3.Text
            strsql!tgl_kembali = text4.Text
            strsql!tahun = text5.Text
            strsql!gol = Trim(Text12.Text)
            strsql!pangkat = Trim(Text13.Text)
            strsql!jabatan = Trim(Text14.Text)
            strsql!Eselon = Trim(Text15.Text)
            strsql!Tingkat = Trim(Text16.Text)
        strsql.update
        'looping
        respo = MsgBox("Data Berhasil di Simpan ...!", vbInformation, "Sim real1isasi ....")
        Text1.Text = ""
        text2.Text = ""
        Text12.Text = ""
        Text13.Text = ""
        Text14.Text = ""
        Text15.Text = ""
        Text16.Text = ""
        Text10.Text = ""
        Text11.Text = ""
        Text1.SetFocus
End If
SetLV2
SetLV
Koneksi25
sql = "SELECT tb_pengikut_sppd.nip,tb_pengikut_sppd.nama,tb_pengikut_sppd.tgl_berangkat,tb_pengikut_sppd.tgl_kembali From tb_pengikut_sppd where no_agenda='" + Trim(Label8.Caption) + "' and tahun='" + Trim(text5.Text) + "'"
StrSql25.Open sql
TplGrid
Set StrSql25 = Nothing
Call setBackColorListView(lv, Picture1)
counter
End Sub

Private Sub Command5_Click()
If text2.Text = "" Then
    respo = MsgBox("Maaf Anda Belum Memilih Nama PNS ... !", vbCritical, "Sim SPPD")
    Exit Sub
End If
respo = MsgBox("Anda Yakin Record Akan Dihapus", vbYesNo, "Hapus Data")
If respo = vbYes Then
    Koneksi1
    sql = "DELETE from tb_pengikut_sppd where nip='" + Trim(Text1.Text) + "' and no_agenda='" + Trim(Label8.Caption) + "' and tahun='" + Trim(text5.Text) + "'"
    strsql.Open sql
    Text1.Text = ""
    text2.Text = ""
    Text6.Text = ""
    Text7.Text = ""
    text2.SetFocus
    command5.Enabled = False
Else
    Text1.Text = ""
    text2.Text = ""
    Text6.Text = ""
    Text7.Text = ""
    text2.SetFocus
    command5.Enabled = False
End If
SetLV2
SetLV
Koneksi25
sql = "SELECT tb_pengikut_sppd.nip,tb_pengikut_sppd.nama,tb_pengikut_sppd.tgl_berangkat,tb_pengikut_sppd.tgl_kembali From tb_pengikut_sppd where no_agenda='" + Trim(Label8.Caption) + "' and tahun='" + Trim(text5.Text) + "'"
StrSql25.Open sql
TplGrid
Set StrSql25 = Nothing
Call setBackColorListView(lv, Picture1)
counter
End Sub

Private Sub command6_click()
Unload Me
fsppd.Enabled = True
End Sub

Private Sub Form_Activate()
command5.Enabled = False
'Text2.SetFocus
SetLV2
SetLV
Koneksi25
sql = "SELECT tb_pengikut_sppd.nip,tb_pengikut_sppd.nama,tb_pengikut_sppd.tgl_berangkat,tb_pengikut_sppd.tgl_kembali From tb_pengikut_sppd where no_agenda='" + Trim(Label8.Caption) + "' and tahun='" + Trim(text5.Text) + "'"
'sql = "SELECT kdprogram,kdkegiatan,kegiatan,anggaran,target1,target2,real1,sblmperubahan,sblmperubahan2 From tb_kegiatananggaran where tahun='" + Trim(Combo1.Text) + "' and kdsumberdana='" + Trim(text2.Text) + "' and kduptd='" + Trim(Text3.Text) + "' and kdprogram='" + Trim(Text4.Text) + "' order by kdkegiatan"
StrSql25.Open sql
TplGrid
Set StrSql25 = Nothing
Call setBackColorListView(lv, Picture1)
counter
End Sub

Private Sub counter()
Koneksi1
sql = "SELECT count(no_agenda) as jml1 from tb_pengikut_sppd where no_agenda='" + Trim(Label8.Caption) + "' and tahun='" + Trim(text5.Text) + "'"
strsql.Open sql
Label1.Caption = strsql!jml1
End Sub

Private Sub Form_MouseMove(Button As Integer, Shift As Integer, x As Single, Y As Single)
        Label4.Font.Bold = False
        Label4.BackColor = vbWhite
        Label4.ForeColor = vbBlack
End Sub

Private Sub Label4_Click()
fpengikut2.Show (1)
'pengikut.Enabled = False
End Sub

Private Sub Label4_MouseMove(Button As Integer, Shift As Integer, x As Single, Y As Single)
      Label4.BackColor = vbWhite
      Label4.ForeColor = vbRed
      Label4.Font.Bold = True
End Sub

Private Sub lv_Click()
Dim mylist As ListItem
'If text2.Text = "" Or Text3.Text = "" Or Text4.Text = "" Then
'    respo = MsgBox("Maaf Ada Yang Belum Dipilih ...!", vbInformation, "Sim realisasi ...")
'    Exit Sub
'Else
    Koneksi25
    sql = "SELECT tb_pengikut_sppd.nip,tb_pengikut_sppd.nama,tb_pengikut_sppd.tgl_berangkat,tb_pengikut_sppd.tgl_kembali From tb_pengikut_sppd where no_agenda='" + Trim(Label8.Caption) + "' and tahun='" + Trim(text5.Text) + "' order by nip"
    'sql = "SELECT kdprogram,kdkegiatan,kegiatan,anggaran,target1,target2,real1,sblmperubahan,sblmperubahan2 From tb_kegiatananggaran where tahun='" + Trim(Combo1.Text) + "' and kdsumberdana='" + Trim(text2.Text) + "' and kduptd='" + Trim(Text3.Text) + "' and kdprogram='" + Trim(Text4.Text) + "'"
    'order by kdkegiatan"
    StrSql25.Open sql
            If Not pengikut.lv.SelectedItem Is Nothing Then
                Set mylist = Me.lv.SelectedItem
                pengikut.Text1.Text = mylist
                pengikut.text2.Text = mylist.SubItems(1)
                'pengikut.Text6.Text = Format(mylist.SubItems(5), "############")
                pengikut.Text6.Text = mylist.SubItems(2)
                pengikut.Text7.Text = mylist.SubItems(3)
                'fkegiatan.text9.Text = mylist.SubItems(8)
                'command4.Enabled = False
                command5.Enabled = True
                'text1.SetFocus
            End If
'End If
End Sub

Private Sub Text1_Change()
'On Error Resume Next
    Koneksi1
    sql = " SELECT * FROM tb_data where nipbaru2='" + Trim(Text1.Text) + "'"
    strsql.Open sql
    If strsql.RecordCount > 0 Then
        Text10.Text = strsql!kd_gol
        Text11.Text = strsql!kd_jabatan
    End If

    Koneksi3
    sql = " SELECT * FROM tb_pengikut_sppd where nip='" + Trim(Text1.Text) + "' and tahun='" + Trim(text5.Text) + "' order by tahun, no_agenda"
    strsql3.Open sql
    On Error Resume Next
    strsql3.MoveFirst
    Do While Not strsql3.EOF
    If strsql3.RecordCount > 0 Then
        Text6.Text = strsql3!tgl_berangkat
        Text7.Text = strsql3!tgl_kembali
        'Text52.Text = strsql3!kendaraan
    strsql3.MoveNext
    End If
    Loop

    Koneksi2
    sql = " SELECT * FROM tb_sppd where nip9='" + Trim(Text1.Text) + "' and tahun='" + Trim(text5.Text) + "' order by tahun, no_agenda"
    strsql2.Open sql
    On Error Resume Next
    strsql2.MoveFirst
    Do While Not strsql2.EOF
    If strsql2.RecordCount > 0 Then
        Text8.Text = strsql2!tgl_berangkat
        Text9.Text = strsql2!tgl_kembali
        'Text52.Text = strsql3!kendaraan
    strsql2.MoveNext
    End If
    Loop
End Sub

'End If
'End Sub
Private Sub cekk()
    Dim tgl11 As String
    Dim tgl21 As String
    Dim tgl31 As String
    Dim tgl41 As String
    varmeb11 = CDate(text3.Text)
    tgl11 = varmeb11
    tgl11 = Format(varmeb11, "yyyy-mm-dd")
    varmeb21 = CDate(Text8.Text)
    tgl21 = varmeb21
    tgl21 = Format(varmeb21, "yyyy-mm-dd")
    varmeb31 = CDate(Text9.Text)
    tgl31 = varmeb31
    tgl31 = Format(varmeb31, "yyyy-mm-dd")
    varmeb41 = CDate(text4.Text)
    tgl41 = varmeb41
    tgl41 = Format(varmeb41, "yyyy-mm-dd")
        
        'If tgl11 >= tgl21 And tgl11 <= tgl31 Or tgl21 >= tgl21 And tgl21 <= tgl31 Then
        If tgl11 <= tgl21 Or tgl41 <= tgl31 Then
            respo = MsgBox("Nama" + " " + UCase(Trim(text2.Text)) + " " + "Sedang Melakukan Perjalanan Dinas Pada Tanggal" + " " + Text8.Text + " " + "Sampai Tanggal" + " " + Text9.Text, vbInformation, "Sim Surat")
            'Exit Sub
            Text1.Text = ""
            text2.Text = ""
            Text6.Text = ""
            Text7.Text = ""
            Text8.Text = ""
            Text9.Text = ""
            Text1.SetFocus
        End If
End Sub

Private Sub text10_Change()
    Koneksi12
    sql = " SELECT * FROM tb_gol where kd_gol='" + Trim(Text10.Text) + "'"
    StrSql12.Open sql
    If StrSql12.RecordCount > 0 Then
        Text12.Text = StrSql12!gol
        Text13.Text = StrSql12!pangkat
    End If
End Sub

Private Sub Text11_Change()
    Koneksi13
    sql = " SELECT * FROM tb_jabatan where kd_jabatan='" + Trim(Text11.Text) + "'"
    StrSql13.Open sql
    If StrSql13.RecordCount > 0 Then
        Text14.Text = StrSql13!jabatan
        Text15.Text = StrSql13!Eselon
        Text16.Text = StrSql13!Tingkat
    End If
End Sub

