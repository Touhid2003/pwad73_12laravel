import React from 'react'
import { Link } from '@inertiajs/react';

function Navbar() {
  return (
    <>
     <header className="default-header">
  <nav className="navbar navbar-expand-lg  navbar-light">
    <div className="container">
      <a className="navbar-brand" href="index.html">
        <img src="img/logo.png" alt />
      </a>
      <button className="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span className="lnr lnr-menu" />
      </button>
      <div className="collapse navbar-collapse justify-content-end align-items-center" id="navbarSupportedContent">
        <ul className="navbar-nav">
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About</a></li>
          <li><a href="courses.html">Courses</a></li>
          {/* Dropdown */}
          <li className="dropdown">
            <a className="dropdown-toggle" href="#" data-toggle="dropdown">
              Pages
            </a>
            <div className="dropdown-menu">
              <a className="dropdown-item" href="elements.html">Elements</a>
              <a className="dropdown-item" href="course-details.html">Course Details</a>
            </div>
          </li>
          <li className="dropdown">
            <a className="dropdown-toggle" href="#" data-toggle="dropdown">
              Blog
            </a>
            <div className="dropdown-menu">
              <a className="dropdown-item" href="blog-home.html">Blog Home</a>
              <a className="dropdown-item" href="blog-single.html">Blog Details</a>
            </div>
          </li>
          <li><a href="contacts.html">Contacts</a></li>
          <li>
            <button className="search">
              <span className="lnr lnr-magnifier" id="search" />
            </button>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <div className="search-input" id="search-input-box">
    <div className="container">
      <form className="d-flex justify-content-between">
        <input type="text" className="form-control" id="search-input" placeholder="Search Here" />
        <button type="submit" className="btn" />
        <span className="lnr lnr-cross" id="close-search" title="Close Search" />
      </form>
    </div>
  </div>
</header>

    </>
  )
}

export default Navbar
