using System.Collections.ObjectModel;
using System.ComponentModel;
using System.Runtime.CompilerServices;
using System.Windows.Input;
using StudentManager.Data;
using StudentManager.Models;

namespace StudentManager.ViewModels;

public class StudentViewModel : INotifyPropertyChanged
{
    private readonly StudentRepository _repository = new();
    private Student _selectedStudent = CreateEmptyStudent();
    private string _searchText = string.Empty;
    private string _statusMessage = "Siap. Pastikan database StudentDB sudah dibuat.";

    public StudentViewModel()
    {
        SaveCommand = new RelayCommand(Save);
        DeleteCommand = new RelayCommand(Delete, () => SelectedStudent.Id > 0);
        ResetCommand = new RelayCommand(Reset);
        SearchCommand = new RelayCommand(Search);
        ReloadCommand = new RelayCommand(LoadData);
        LoadData();
    }

    public ObservableCollection<Student> Students { get; } = new();

    public IReadOnlyList<string> Majors { get; } =
        new[] { "Informatika", "Sistem Informasi" };

    public IReadOnlyList<string> Genders { get; } =
        new[] { "Laki-laki", "Perempuan" };

    public Student SelectedStudent
    {
        get => _selectedStudent;
        set
        {
            _selectedStudent = value;
            OnPropertyChanged();
            (DeleteCommand as RelayCommand)?.Refresh();
        }
    }

    public string SearchText
    {
        get => _searchText;
        set => SetField(ref _searchText, value);
    }

    public string StatusMessage
    {
        get => _statusMessage;
        private set => SetField(ref _statusMessage, value);
    }

    public int TotalStudents => Students.Count;

    public int TotalInformatika =>
        Students.Count(student => student.Jurusan == "Informatika");

    public int TotalSistemInformasi =>
        Students.Count(student => student.Jurusan == "Sistem Informasi");

    public int TotalLakiLaki =>
        Students.Count(student => student.Gender == "Laki-laki");

    public int TotalPerempuan =>
        Students.Count(student => student.Gender == "Perempuan");

    public ICommand SaveCommand { get; }
    public ICommand DeleteCommand { get; }
    public ICommand ResetCommand { get; }
    public ICommand SearchCommand { get; }
    public ICommand ReloadCommand { get; }

    public event PropertyChangedEventHandler? PropertyChanged;

    private void LoadData()
    {
        try
        {
            ReplaceStudents(_repository.GetAll());
            StatusMessage = $"{Students.Count} data mahasiswa berhasil dimuat.";
        }
        catch (Exception exception)
        {
            Students.Clear();
            RefreshStatistics();
            StatusMessage = $"Database belum siap: {exception.Message}";
        }
    }

    private void Save()
    {
        if (!ValidateStudent())
        {
            return;
        }

        try
        {
            if (SelectedStudent.Id == 0)
            {
                _repository.Insert(SelectedStudent);
                StatusMessage = "Data mahasiswa berhasil ditambahkan.";
            }
            else
            {
                _repository.Update(SelectedStudent);
                StatusMessage = "Data mahasiswa berhasil diperbarui.";
            }

            LoadData();
            Reset();
        }
        catch (Exception exception)
        {
            StatusMessage = $"Data gagal disimpan: {exception.Message}";
        }
    }

    private void Delete()
    {
        if (SelectedStudent.Id == 0)
        {
            StatusMessage = "Pilih data yang ingin dihapus terlebih dahulu.";
            return;
        }

        try
        {
            _repository.Delete(SelectedStudent.Id);
            LoadData();
            Reset();
            StatusMessage = "Data mahasiswa berhasil dihapus.";
        }
        catch (Exception exception)
        {
            StatusMessage = $"Data gagal dihapus: {exception.Message}";
        }
    }

    private void Search()
    {
        try
        {
            List<Student> result = string.IsNullOrWhiteSpace(SearchText)
                ? _repository.GetAll()
                : _repository.Search(SearchText.Trim());

            ReplaceStudents(result);
            StatusMessage = $"Menampilkan {Students.Count} hasil pencarian.";
        }
        catch (Exception exception)
        {
            StatusMessage = $"Pencarian gagal: {exception.Message}";
        }
    }

    private void Reset()
    {
        SelectedStudent = CreateEmptyStudent();
    }

    private bool ValidateStudent()
    {
        if (string.IsNullOrWhiteSpace(SelectedStudent.NIM)
            || string.IsNullOrWhiteSpace(SelectedStudent.Nama)
            || string.IsNullOrWhiteSpace(SelectedStudent.Jurusan)
            || string.IsNullOrWhiteSpace(SelectedStudent.Gender))
        {
            StatusMessage = "NIM, nama, jurusan, dan gender wajib diisi.";
            return false;
        }

        return true;
    }

    private void ReplaceStudents(IEnumerable<Student> students)
    {
        Students.Clear();
        foreach (Student student in students)
        {
            Students.Add(student);
        }

        RefreshStatistics();
    }

    private void RefreshStatistics()
    {
        OnPropertyChanged(nameof(TotalStudents));
        OnPropertyChanged(nameof(TotalInformatika));
        OnPropertyChanged(nameof(TotalSistemInformasi));
        OnPropertyChanged(nameof(TotalLakiLaki));
        OnPropertyChanged(nameof(TotalPerempuan));
    }

    private static Student CreateEmptyStudent()
    {
        return new Student
        {
            Jurusan = "Informatika",
            Gender = "Laki-laki"
        };
    }

    private void SetField<T>(
        ref T field,
        T value,
        [CallerMemberName] string? propertyName = null)
    {
        if (EqualityComparer<T>.Default.Equals(field, value))
        {
            return;
        }

        field = value;
        OnPropertyChanged(propertyName);
    }

    private void OnPropertyChanged([CallerMemberName] string? propertyName = null)
    {
        PropertyChanged?.Invoke(this, new PropertyChangedEventArgs(propertyName));
    }
}
