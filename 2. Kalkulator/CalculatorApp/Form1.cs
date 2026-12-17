using System.Globalization;

namespace CalculatorApp;

public partial class Form1 : Form
{
    private double firstNumber;
    private double secondNumber;
    private double result;
    private string operation = string.Empty;

    public Form1()
    {
        InitializeComponent();
    }

    private void NumberButton_Click(object? sender, EventArgs e)
    {
        if (sender is not Button button)
        {
            return;
        }

        txtDisplay.Text = txtDisplay.Text == "0"
            ? button.Text
            : txtDisplay.Text + button.Text;
    }

    private void OperatorButton_Click(object? sender, EventArgs e)
    {
        if (sender is not Button button || !TryReadDisplay(out firstNumber))
        {
            ShowInputError();
            return;
        }

        operation = button.Text;
        txtDisplay.Text = "0";
    }

    private void btnEquals_Click(object? sender, EventArgs e)
    {
        try
        {
            if (string.IsNullOrEmpty(operation)
                || !TryReadDisplay(out secondNumber))
            {
                ShowInputError();
                return;
            }

            result = operation switch
            {
                "+" => firstNumber + secondNumber,
                "−" => firstNumber - secondNumber,
                "×" => firstNumber * secondNumber,
                "÷" => Divide(firstNumber, secondNumber),
                _ => throw new InvalidOperationException("Operator tidak dikenali.")
            };

            txtDisplay.Text = result.ToString("G15", CultureInfo.InvariantCulture);
            operation = string.Empty;
        }
        catch (DivideByZeroException exception)
        {
            MessageBox.Show(exception.Message, "Error", MessageBoxButtons.OK, MessageBoxIcon.Error);
            ResetCalculator();
        }
        catch (Exception exception)
        {
            MessageBox.Show(exception.Message, "Error", MessageBoxButtons.OK, MessageBoxIcon.Error);
        }
    }

    private void btnClear_Click(object? sender, EventArgs e)
    {
        ResetCalculator();
    }

    private void btnDecimal_Click(object? sender, EventArgs e)
    {
        if (!txtDisplay.Text.Contains('.', StringComparison.Ordinal))
        {
            txtDisplay.Text += ".";
        }
    }

    private bool TryReadDisplay(out double number)
    {
        return double.TryParse(
            txtDisplay.Text,
            NumberStyles.Float,
            CultureInfo.InvariantCulture,
            out number);
    }

    private static double Divide(double first, double second)
    {
        if (second == 0)
        {
            throw new DivideByZeroException("Pembagian dengan nol tidak diperbolehkan.");
        }

        return first / second;
    }

    private void ResetCalculator()
    {
        firstNumber = 0;
        secondNumber = 0;
        result = 0;
        operation = string.Empty;
        txtDisplay.Text = "0";
    }

    private static void ShowInputError()
    {
        MessageBox.Show(
            "Masukkan angka dan operator yang valid terlebih dahulu.",
            "Input tidak valid",
            MessageBoxButtons.OK,
            MessageBoxIcon.Warning);
    }
}
