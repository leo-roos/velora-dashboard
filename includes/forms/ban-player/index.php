<form id="ban-form">
    <label for="ban-reason">Ban Reason</label>
    <input type="text" name="ban-reason" placeholder="Mass RDM">

    <label for="ban-length">Ban Length</label>
    <select name="ban-length">
        <option value="1h">1 Hour</option>
        <option value="6h">6 Hours</option>
        <option value="12h">12 Hours</option>
        <option value="1d">1 Day</option>
        <option value="3d">3 Days</option>
        <option value="1w">1 Week</option>
        <option value="1m">1 Month</option>
        <option value="p">Permanent</option>
        <option value="custom">Custom</option>
    </select>

    <label class="hidden" for="ban-length-custom">Ban Length (custom)</label>
    <input class="hidden" type="text" name="ban-length-custom" placeholder="1y 1M 1w 1d 12h 10m">

    <label for="additional-info">Additional info</label>
    <input type="text" name="additional-info" placeholder="clip URL">

    <input type="submit" value="Ban Player">
</form>