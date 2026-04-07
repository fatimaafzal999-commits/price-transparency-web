@extends('admin.layout')

@section('title', 'Agent Listing - Admin Panel')

@section('content')


    <!--START OF PAGE CONTENT-->
    <section class="tickets-bg">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 bg-white rounded pl-4 mb-200">
                    <div class="row">
                        <div class="col-md-12 col-lg-12">
                            <div class="row">
                                <div class="col-md-8 tbl-head">All Agents</div>
                                <div class="col-md-4 text-right" style="position: relative">
                                    <div class="input-box">
                                    <img id="search-icon" src="{{ asset('html/assets/img/search.svg') }}" alt="Search Icon" style="position: absolute;top: 10px;margin-left: 5px;">
                                    <input type="text" id="myInput" onkeyup="myFunction()"  style="width:224px;padding: 7px 5px 7px 26px;background: #FCFDFE;
    border: 1px solid #F0F1F7;
    box-sizing: border-box;
    outline: none;
    border-radius: 8px;" placeholder="Search Agent" title="Type in a name">
                                    </div>
                                </div>
                                {{--<div class="col-md-2 tbl-right-data">--}}

                                    {{--<button class="add-agent">New agent</button>--}}
                                {{--</div>--}}
                            </div>
                            <table id="mytable" class="table agents-table mt-3">
                                <thead>
                                <tr>
                                    <th scope="col">Full Name</th>
                                    <th scope="col">Position</th>
                                    <th scope="col">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>
                                            <div class="row">
                                                <div class="col-md-2">
                                                    <img src="{{ asset('html/assets/img/man.svg') }}" alt="User Avatar" class="call-req-user"/>
                                                </div>
                                                <div class="col-md-10">
                                                    <p class="agent-title">{{ $user->first_name . ' ' . $user->last_name }} </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="position">{{ $user->roles->first()->display_name ?? '' }} </td>
                                        <td>
                                            <a href="{{ URL::to('admin/help-hotline', $user->id) }}" class="view-tickets">View Tickets</a>
                                        </td>

                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
    <script src="{{ asset('html/assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js" integrity="sha384-bX64nQ/u/Jovgh0rdhdtHy2BMWv9TOOds6b4reiVcJ0KcA76JdIxmwar1pN2NsUj" crossorigin="anonymous"></script>
    <script>
        var x, i, j, l, ll, selElmnt, a, b, c;
        /*look for any elements with the class "custom-select":*/
        x = document.getElementsByClassName("custom-select");
        l = x.length;

        for (i = 0; i < l; i++) {
            selElmnt = x[i].getElementsByTagName("select")[0];
            ll = selElmnt.length;
            /*for each element, create a new DIV that will act as the selected item:*/
            a = document.createElement("DIV");
            a.setAttribute("class", "select-selected");
            a.innerHTML = selElmnt.options[selElmnt.selectedIndex].innerHTML;
            x[i].appendChild(a);
            /*for each element, create a new DIV that will contain the option list:*/
            b = document.createElement("DIV");
            b.setAttribute("class", "select-items select-hide");
            for (j = 1; j < ll; j++) {
                /*for each option in the original select element,
                create a new DIV that will act as an option item:*/
                c = document.createElement("DIV");
                c.innerHTML = selElmnt.options[j].innerHTML;
                c.addEventListener("click", function(e) {
                    /*when an item is clicked, update the original select box,
                    and the selected item:*/
                    var y, i, k, s, h, sl, yl;
                    s = this.parentNode.parentNode.getElementsByTagName("select")[0];
                    sl = s.length;
                    h = this.parentNode.previousSibling;
                    for (i = 0; i < sl; i++) {
                        if (s.options[i].innerHTML == this.innerHTML) {
                            s.selectedIndex = i;
                            h.innerHTML = this.innerHTML;
                            y = this.parentNode.getElementsByClassName("same-as-selected");
                            yl = y.length;
                            for (k = 0; k < yl; k++) {
                                y[k].removeAttribute("class");
                            }
                            this.setAttribute("class", "same-as-selected");
                            break;
                        }
                    }
                    h.click();
                });
                b.appendChild(c);
            }
            x[i].appendChild(b);
            a.addEventListener("click", function(e) {
                /*when the select box is clicked, close any other select boxes,
                and open/close the current select box:*/
                e.stopPropagation();
                closeAllSelect(this);
                this.nextSibling.classList.toggle("select-hide");
                this.classList.toggle("select-arrow-active");
            });
        }
        function closeAllSelect(elmnt) {
            /*a function that will close all select boxes in the document,
            except the current select box:*/
            var x, y, i, xl, yl, arrNo = [];
            x = document.getElementsByClassName("select-items");
            y = document.getElementsByClassName("select-selected");
            xl = x.length;
            yl = y.length;
            for (i = 0; i < yl; i++) {
                if (elmnt == y[i]) {
                    arrNo.push(i)
                } else {
                    y[i].classList.remove("select-arrow-active");
                }
            }
            for (i = 0; i < xl; i++) {
                if (arrNo.indexOf(i)) {
                    x[i].classList.add("select-hide");
                }
            }
        }
        /*if the user clicks anywhere outside the select box,
        then close all select boxes:*/
        document.addEventListener("click", closeAllSelect);
        function myFunction() {
            var input, filter, table, tr, td, i, txtValue;
            input = document.getElementById("myInput");
            filter = input.value.toUpperCase();
            table = document.getElementById("mytable");
            tr = table.getElementsByTagName("tr");
            for (i = 0; i < tr.length; i++) {
                td = tr[i].getElementsByTagName("td")[0];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }

        $(document).ready(function () {
            $('#mytable').DataTable({
                searching: false,
                bLengthChange: true,
                bInfo: true,
                lengthMenu: [[5, 10, 25, 50, -1],[5, 10, 25, 50, "All"]],
                ordering:false
            });
            $("#mytable_paginate").parent().css({"max-width": 100});
            $("#mytable_paginate").parent().parent().css({"padding-left": "73%"});
            $("#mytable_info").parent().css({"max-width": 600});
            $("#mytable_info").css({"width": 100});

            $("#mytable_length").parent().addClass("custom-pos");
            $(document).on('click', '.paginate_button', function() {
                document.getElementById('mytable_info').innerHTML
                    = document.getElementById('mytable_info')
                    .innerHTML.replace(/Showing/g, "");
                document.getElementById('mytable_info').innerHTML
                    = document.getElementById('mytable_info')
                    .innerHTML.replace(/entries/g, "");
            });
            $(document).on('click', '.custom-select', function() {
                document.getElementById('mytable_info').innerHTML
                    = document.getElementById('mytable_info')
                    .innerHTML.replace(/Showing/g, "");
                document.getElementById('mytable_info').innerHTML
                    = document.getElementById('mytable_info')
                    .innerHTML.replace(/entries/g, "");
            });
            document.getElementById('mytable_info').innerHTML
                = document.getElementById('mytable_info')
                .innerHTML.replace(/Showing/g, "");
            document.getElementById('mytable_info').innerHTML
                = document.getElementById('mytable_info')
                .innerHTML.replace(/entries/g, "");

        });

    </script>
@endsection
