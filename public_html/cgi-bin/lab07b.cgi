#!/usr/bin/perl
use strict;
use warnings;

sub decode_field {
  my ($value) = @_;
  $value =~ tr/+/ /;
  $value =~ s/%([0-9A-Fa-f]{2})/chr(hex($1))/eg;
  return $value;
}

sub escape_html {
  my ($value) = @_;
  $value =~ s/&/&amp;/g;
  $value =~ s/</&lt;/g;
  $value =~ s/>/&gt;/g;
  $value =~ s/"/&quot;/g;
  return $value;
}

my $body = '';
if (($ENV{REQUEST_METHOD} // '') eq 'POST') {
  read(STDIN, $body, $ENV{CONTENT_LENGTH} // 0);
}

my %fields;
for my $pair (split /&/, $body) {
  my ($name, $value) = split /=/, $pair, 2;
  $fields{decode_field($name)} = decode_field($value // '');
}

my $city    = $fields{city} // '';
my $country = escape_html($fields{country} // '');
my $picture = escape_html($fields{picture} // '');

print "Content-Type: text/html; charset=UTF-8\r\n\r\n";
print <<'HTML';
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 07 | Perl Result</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://www.cs.torontomu.ca/~pkhine/lab07/style.css" rel="stylesheet">
</head>
<body class="lab-result">
    <main>
        <article>
HTML

if ($city =~ /\A[A-Za-z' -]+\z/) {
  $city = escape_html($city);
  print qq(            <h1>$city</h1>\n);
  print qq(            <p>$country</p>\n);
  print qq(            <img src="$picture" alt="Photo of $city">\n);
} else {
  print <<'HTML';
            <h1>Invalid city name</h1>
            <p>Enter a city name using only letters, apostrophes, hyphens, and spaces.</p>
HTML
}

print <<'HTML';
        </article>
        <p><a href="https://www.cs.torontomu.ca/~pkhine/lab07/">Back to the form</a></p>
    </main>
</body>
</html>
HTML
