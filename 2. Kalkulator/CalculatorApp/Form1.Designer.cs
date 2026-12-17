#nullable enable

namespace CalculatorApp;

partial class Form1
{
    private System.ComponentModel.IContainer? components;
    private Label lblTitle = null!;
    private TextBox txtDisplay = null!;
    private Button btn7 = null!;
    private Button btn8 = null!;
    private Button btn9 = null!;
    private Button btnDivide = null!;
    private Button btn4 = null!;
    private Button btn5 = null!;
    private Button btn6 = null!;
    private Button btnMultiply = null!;
    private Button btn1 = null!;
    private Button btn2 = null!;
    private Button btn3 = null!;
    private Button btnMinus = null!;
    private Button btn0 = null!;
    private Button btnDecimal = null!;
    private Button btnClear = null!;
    private Button btnPlus = null!;
    private Button btnEquals = null!;

    protected override void Dispose(bool disposing)
    {
        if (disposing)
        {
            components?.Dispose();
        }

        base.Dispose(disposing);
    }

    private void InitializeComponent()
    {
        components = new System.ComponentModel.Container();
        lblTitle = new Label();
        txtDisplay = new TextBox();
        btn7 = CreateButton("7", 24, 118);
        btn8 = CreateButton("8", 114, 118);
        btn9 = CreateButton("9", 204, 118);
        btnDivide = CreateButton("÷", 294, 118);
        btn4 = CreateButton("4", 24, 178);
        btn5 = CreateButton("5", 114, 178);
        btn6 = CreateButton("6", 204, 178);
        btnMultiply = CreateButton("×", 294, 178);
        btn1 = CreateButton("1", 24, 238);
        btn2 = CreateButton("2", 114, 238);
        btn3 = CreateButton("3", 204, 238);
        btnMinus = CreateButton("−", 294, 238);
        btn0 = CreateButton("0", 24, 298);
        btnDecimal = CreateButton(".", 114, 298);
        btnClear = CreateButton("C", 204, 298);
        btnPlus = CreateButton("+", 294, 298);
        btnEquals = CreateButton("=", 24, 358);

        SuspendLayout();

        lblTitle.AutoSize = true;
        lblTitle.Font = new Font("Segoe UI", 16F, FontStyle.Bold);
        lblTitle.Location = new Point(24, 18);
        lblTitle.Name = "lblTitle";
        lblTitle.Size = new Size(119, 30);
        lblTitle.Text = "Calculator";

        txtDisplay.BackColor = Color.White;
        txtDisplay.Font = new Font("Segoe UI", 22F, FontStyle.Regular);
        txtDisplay.Location = new Point(24, 60);
        txtDisplay.Name = "txtDisplay";
        txtDisplay.ReadOnly = true;
        txtDisplay.Size = new Size(350, 47);
        txtDisplay.TabStop = false;
        txtDisplay.Text = "0";
        txtDisplay.TextAlign = HorizontalAlignment.Right;

        btnEquals.Size = new Size(350, 52);
        btnEquals.TabIndex = 16;
        btnEquals.Click += btnEquals_Click;

        Controls.Add(lblTitle);
        Controls.Add(txtDisplay);
        Controls.AddRange(new Control[]
        {
            btn7, btn8, btn9, btnDivide,
            btn4, btn5, btn6, btnMultiply,
            btn1, btn2, btn3, btnMinus,
            btn0, btnDecimal, btnClear, btnPlus,
            btnEquals
        });

        AutoScaleDimensions = new SizeF(7F, 15F);
        AutoScaleMode = AutoScaleMode.Font;
        BackColor = Color.FromArgb(245, 247, 250);
        ClientSize = new Size(398, 430);
        FormBorderStyle = FormBorderStyle.FixedSingle;
        MaximizeBox = false;
        Name = "Form1";
        StartPosition = FormStartPosition.CenterScreen;
        Text = "Calculator";
        ResumeLayout(false);
        PerformLayout();
    }

    private Button CreateButton(string text, int left, int top)
    {
        Button button = new()
        {
            BackColor = Color.White,
            FlatStyle = FlatStyle.Flat,
            Font = new Font("Segoe UI", 13F, FontStyle.Bold),
            Location = new Point(left, top),
            Name = GetButtonName(text),
            Size = new Size(80, 52),
            TabStop = true,
            Text = text,
            UseVisualStyleBackColor = false
        };

        button.FlatAppearance.BorderColor = Color.FromArgb(210, 218, 230);

        if (char.IsDigit(text[0]))
        {
            button.Click += NumberButton_Click;
        }
        else if (text is "+" or "−" or "×" or "÷")
        {
            button.Click += OperatorButton_Click;
        }
        else if (text == ".")
        {
            button.Click += btnDecimal_Click;
        }
        else if (text == "C")
        {
            button.Click += btnClear_Click;
        }

        return button;
    }

    private static string GetButtonName(string text)
    {
        return text switch
        {
            "÷" => "btnDivide",
            "×" => "btnMultiply",
            "−" => "btnMinus",
            "+" => "btnPlus",
            "." => "btnDecimal",
            "C" => "btnClear",
            "=" => "btnEquals",
            _ => $"btn{text}"
        };
    }
}
