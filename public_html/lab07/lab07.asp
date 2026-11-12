<%@ Language="VBScript" CodePage="65001" %>
<%
Option Explicit
Response.Charset = "UTF-8"

Dim city, country, picture, cityPattern, message
message = ""

If Request.ServerVariables("REQUEST_METHOD") = "POST" Then
  city = Request.Form("city")
  country = Request.Form("country")
  picture = Request.Form("picture")

  Set cityPattern = New RegExp
  cityPattern.Pattern = "[^A-Za-z' -]"
  If Len(city) = 0 Or cityPattern.Test(city) Then
    message = "Enter a city name using only letters, apostrophes, hyphens, and spaces."
  End If
  Set cityPattern = Nothing
Else
  message = "Submit the city form to view a result."
End If
%>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 07 | ASP Result</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://www.cs.torontomu.ca/~pkhine/lab07/style.css" rel="stylesheet">
  </head>
  <body class="lab-result">
    <main>
      <article>
      <% If message = "" Then %>
        <h1><%= Server.HTMLEncode(city) %></h1>
        <p><%= Server.HTMLEncode(country) %></p>
        <img src="<%= Server.HTMLEncode(picture) %>" alt="Photo of <%= Server.HTMLEncode(city) %>">
      <% Else %>
        <h1>City form error</h1>
        <p><%= Server.HTMLEncode(message) %></p>
      <% End If %>
      </article>
      <p><a href="https://www.cs.torontomu.ca/~pkhine/lab07/">Back to the form</a></p>
    </main>
  </body>
</html>
