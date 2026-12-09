import Navbar from "@/Components/Navbar";
import React from "react";

function Home(props) {
    const {title, mass,pithas, student} = props ;
    return (
        <>
            <Navbar />
            <hr />
            <br />
            <h1> Home</h1> <br />

            {props.title} <br /> <br />
            {props.mass} <br /> <br />

            {props.pithas.map((x)=> {
                return (
                        <ul>
                            <li>{x}</li>
                        </ul>
                )
            })}

        
            <table border="1">
                 <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Address</th>
                </tr>

            {props.student.map((x) => {
                return (
            <tr>
                <td>{x.id}</td>
                <td>{x.name}</td>
                <td>{x.email}</td>
                <td>{x.address}</td>
                </tr>
                );
                 })}
            </table>
            <br />
            
            <br />
            <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                Mollitia iure repellat dolor tempore aliquam nulla impedit
                officia. Repellat distinctio unde eum. Veritatis dolorem libero
                voluptates, doloribus rem blanditiis fugit molestias ad dolorum
                a neque voluptas modi et unde dicta, eius qui, eaque eveniet
                reiciendis. Voluptatum tenetur, doloribus eveniet aliquam beatae
                voluptatem laborum quae odio in. Laudantium inventore
                blanditiis, voluptates at eos eum itaque atque facilis quia.
                Reprehenderit alias sint dolores eos ad corrupti, repellat modi
                aliquam possimus harum consectetur quasi, veniam expedita
                facilis deserunt atque dolor, nulla explicabo blanditiis aut
                error molestias nam! Tempora voluptatem ea recusandae beatae
                nihil provident.
            </p>
        </>
    );
}

export default Home;
