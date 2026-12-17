using Microsoft.Data.SqlClient;
using StudentManager.Models;

namespace StudentManager.Data;

public class StudentRepository
{
    private const string ConnectionString =
        "Server=(localdb)\\MSSQLLocalDB;" +
        "Database=StudentDB;" +
        "Trusted_Connection=True;" +
        "TrustServerCertificate=True;";

    public List<Student> GetAll()
    {
        const string sql = """
            SELECT Id, NIM, Nama, Jurusan, Gender, Email
            FROM Students
            ORDER BY Id DESC;
            """;

        return ExecuteList(sql);
    }

    public List<Student> Search(string keyword)
    {
        const string sql = """
            SELECT Id, NIM, Nama, Jurusan, Gender, Email
            FROM Students
            WHERE NIM LIKE @Keyword
               OR Nama LIKE @Keyword
               OR Jurusan LIKE @Keyword
            ORDER BY Id DESC;
            """;

        return ExecuteList(sql, command =>
            command.Parameters.AddWithValue("@Keyword", $"%{keyword}%"));
    }

    public void Insert(Student student)
    {
        const string sql = """
            INSERT INTO Students (NIM, Nama, Jurusan, Gender, Email)
            VALUES (@NIM, @Nama, @Jurusan, @Gender, @Email);
            """;

        ExecuteNonQuery(sql, command => AddStudentParameters(command, student));
    }

    public void Update(Student student)
    {
        const string sql = """
            UPDATE Students
            SET NIM = @NIM,
                Nama = @Nama,
                Jurusan = @Jurusan,
                Gender = @Gender,
                Email = @Email
            WHERE Id = @Id;
            """;

        ExecuteNonQuery(sql, command =>
        {
            AddStudentParameters(command, student);
            command.Parameters.AddWithValue("@Id", student.Id);
        });
    }

    public void Delete(int id)
    {
        const string sql = "DELETE FROM Students WHERE Id = @Id;";

        ExecuteNonQuery(sql, command => command.Parameters.AddWithValue("@Id", id));
    }

    private static List<Student> ExecuteList(
        string sql,
        Action<SqlCommand>? configure = null)
    {
        List<Student> students = new();

        using SqlConnection connection = new(ConnectionString);
        using SqlCommand command = new(sql, connection);
        configure?.Invoke(command);
        connection.Open();

        using SqlDataReader reader = command.ExecuteReader();
        while (reader.Read())
        {
            students.Add(new Student
            {
                Id = reader.GetInt32(0),
                NIM = reader.GetString(1),
                Nama = reader.GetString(2),
                Jurusan = reader.GetString(3),
                Gender = reader.GetString(4),
                Email = reader.IsDBNull(5) ? string.Empty : reader.GetString(5)
            });
        }

        return students;
    }

    private static void ExecuteNonQuery(
        string sql,
        Action<SqlCommand> configure)
    {
        using SqlConnection connection = new(ConnectionString);
        using SqlCommand command = new(sql, connection);
        configure(command);
        connection.Open();
        command.ExecuteNonQuery();
    }

    private static void AddStudentParameters(SqlCommand command, Student student)
    {
        command.Parameters.AddWithValue("@NIM", student.NIM);
        command.Parameters.AddWithValue("@Nama", student.Nama);
        command.Parameters.AddWithValue("@Jurusan", student.Jurusan);
        command.Parameters.AddWithValue("@Gender", student.Gender);
        command.Parameters.AddWithValue("@Email", student.Email);
    }
}
