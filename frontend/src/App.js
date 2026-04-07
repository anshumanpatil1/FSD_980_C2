import React, { useEffect, useState } from "react";
import "./App.css";

function App() {
  const [formData, setFormData] = useState({
    firstName: "",
    lastName: "",
    rollNo: "",
    password: "",
    confirmPassword: "",
    contactNumber: ""
  });

  const [students, setStudents] = useState([]);
  const [searchRollNo, setSearchRollNo] = useState("");
  const [message, setMessage] = useState("");

  const fetchStudents = async () => {
    try {
      const res = await fetch("http://localhost:5000/students");
      const data = await res.json();
      setStudents(data);
    } catch (error) {
      console.log(error);
    }
  };

  useEffect(() => {
    fetchStudents();
  }, []);

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handleInsert = async () => {
    try {
      const res = await fetch("http://localhost:5000/students", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify(formData)
      });

      const data = await res.json();
      setMessage(data.message);

      if (res.ok) {
        fetchStudents();
        setFormData({
          firstName: "",
          lastName: "",
          rollNo: "",
          password: "",
          confirmPassword: "",
          contactNumber: ""
        });
      }
    } catch (error) {
      console.log(error);
    }
  };

  const handleSearch = async () => {
    try {
      const res = await fetch(`http://localhost:5000/students/${searchRollNo}`);
      const data = await res.json();

      if (res.ok) {
        setFormData({
          firstName: data.firstName,
          lastName: data.lastName,
          rollNo: data.rollNo,
          password: data.password,
          confirmPassword: data.confirmPassword,
          contactNumber: data.contactNumber
        });
        setMessage("Student found");
      } else {
        setMessage(data.message);
      }
    } catch (error) {
      console.log(error);
    }
  };

  const handleUpdate = async () => {
    try {
      const res = await fetch(`http://localhost:5000/students/${formData.rollNo}`, {
        method: "PUT",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify(formData)
      });

      const data = await res.json();
      setMessage(data.message);
      if (res.ok) {
        fetchStudents();
      }
    } catch (error) {
      console.log(error);
    }
  };

  const handleDelete = async (rollNo) => {
    try {
      const res = await fetch(`http://localhost:5000/students/${rollNo}`, {
        method: "DELETE"
      });

      const data = await res.json();
      setMessage(data.message);
      fetchStudents();
    } catch (error) {
      console.log(error);
    }
  };

  return (
    <div className="container">
      <h1>Student Registration System - MERN CRUD</h1>

      <div className="form-box">
        <input type="text" name="firstName" placeholder="First Name" value={formData.firstName} onChange={handleChange} />
        <input type="text" name="lastName" placeholder="Last Name" value={formData.lastName} onChange={handleChange} />
        <input type="text" name="rollNo" placeholder="Roll No" value={formData.rollNo} onChange={handleChange} />
        <input type="password" name="password" placeholder="Password" value={formData.password} onChange={handleChange} />
        <input type="password" name="confirmPassword" placeholder="Confirm Password" value={formData.confirmPassword} onChange={handleChange} />
        <input type="text" name="contactNumber" placeholder="Contact Number" value={formData.contactNumber} onChange={handleChange} />

        <div className="button-group">
          <button onClick={handleInsert}>Insert</button>
          <button onClick={handleUpdate}>Update</button>
        </div>
      </div>

      <div className="search-box">
        <input
          type="text"
          placeholder="Enter Roll No to Search"
          value={searchRollNo}
          onChange={(e) => setSearchRollNo(e.target.value)}
        />
        <button onClick={handleSearch}>Search</button>
      </div>

      {message && <p className="message">{message}</p>}

      <h2>Student Records</h2>
      <table>
        <thead>
          <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Roll No</th>
            <th>Contact Number</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          {students.map((student) => (
            <tr key={student._id}>
              <td>{student.firstName}</td>
              <td>{student.lastName}</td>
              <td>{student.rollNo}</td>
              <td>{student.contactNumber}</td>
              <td>
                <button className="delete-btn" onClick={() => handleDelete(student.rollNo)}>
                  Delete
                </button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

export default App;