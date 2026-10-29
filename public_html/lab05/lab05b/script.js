function Clock() {
  const [now, setNow] = React.useState(() => new Date());
  React.useEffect(() => {
    const timer = setInterval(() => setNow(new Date()), 1000);
    return () => clearInterval(timer);
  }, []);
  const pad = (value) => String(value).padStart(2, "0");
  const time = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
  return (
    <section className="clock" aria-labelledby="clock-title">
      <h2 id="clock-title">Local Time</h2>
      <time dateTime={time} aria-label={`Current local time: ${time}`}>
        {time}
      </time>
      <p className="clock-date">
        {now.toLocaleDateString(undefined, {
          weekday: "long",
          year: "numeric",
          month: "long",
          day: "numeric",
        })}
      </p>
      <p className="hint">24-hour clock · Your device’s local time</p>
    </section>
  );
}
ReactDOM.createRoot(document.getElementById("root")).render(<Clock />);
