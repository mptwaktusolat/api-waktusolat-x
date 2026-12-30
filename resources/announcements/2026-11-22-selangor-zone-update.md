---
title: 'Selangor to use district based zone starting 2027'
summary: 'Selangor will change the current three (3) zones system to nine (9) zones based on district in Selangor.'
image: images/posts/meta-selangor-update-2027-optim.jpg
updatedAt: '2026-12-30'
---

## Summary

Selangor will implement district-based prayer time zoning starting next year (2027). The original three (3) zones will become nine (9) zones.

~~We don't have the zones or prayer time data for 2027 yet. **More information will be added to this entry from time to time.**~~

<table>
  <thead>
    <tr>
      <th colspan="2">Old zones (until 2026)</th>
      <th colspan="2">New zones (from 2027)</th>
    </tr>
    <tr>
      <th>Code</th>
      <th>District</th>
      <th>Code</th>
      <th>District</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td rowspan="5" style="vertical-align: top;">SGR01</td>
      <td rowspan="5" style="vertical-align: top;">Gombak, Petaling, Sepang, Hulu Langat, Hulu Selangor, Shah Alam</td>
      <td><strong>SGR01</strong></td>
      <td><strong>Hulu Selangor</strong></td>
    </tr>
    <tr>
      <td><strong>SGR02</strong></td>
      <td><strong>Gombak</strong></td>
    </tr>
    <tr>
      <td><strong>SGR03</strong></td>
      <td><strong>Petaling</strong></td>
    </tr>
    <tr>
      <td><strong>SGR04</strong></td>
      <td><strong>Hulu Langat</strong></td>
    </tr>
    <tr>
      <td><strong>SGR05</strong></td>
      <td><strong>Sepang</strong></td>
    </tr>
    <tr>
      <td rowspan="2" style="vertical-align: top;">SGR02</td>
      <td rowspan="2" style="vertical-align: top;">Kuala Selangor, Sabak Bernam</td>
      <td><strong>SGR06</strong></td>
      <td><strong>Sabak Bernam</strong></td>
    </tr>
    <tr>
      <td><strong>SGR07</strong></td>
      <td><strong>Kuala Selangor</strong></td>
    </tr>
    <tr>
      <td rowspan="2" style="vertical-align: top;">SGR03</td>
      <td rowspan="2" style="vertical-align: top;">Klang, Kuala Langat</td>
      <td><strong>SGR08</strong></td>
      <td><strong>Klang</strong></td>
    </tr>
    <tr>
      <td><strong>SGR09</strong></td>
      <td><strong>Kuala Langat</strong></td>
    </tr>
  </tbody>
</table>

We've added a **new temporary endpoint**: [`/zones/next`](https://api.waktusolat.app/docs#tag/zones/GET/zones/next) to allow your app/integrations are ready to account for these changes. The [`/zones`](https://api.waktusolat.app/docs#tag/zones/GET/zones) endpoint will be updated to match the latest zones starting midnight of new year.

Please expect the changes to be reflected in the `/zones` endpoint. We are still working on updating the zones polygons.

## Special Thanks

Shoutout to those who provided insights and brought matters to our attention.

[Xilantra](https://github.com/Xilantra), [haztech-my](https://github.com/haztech-my), [ragibkl](https://github.com/ragibkl), and others.


## References

- https://www.muftiselangor.gov.my/2026/02/12/bengkel-penyelarasan-takwim-waktu-solat-negeri-selangor-tahun-2027/
- https://e-khutbah.jais.gov.my/senarai-khutbah-jumaat/10-07-2026-ilmu-falak-dipelajari-waktu-solat-ditepati/#